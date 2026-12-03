<?php
namespace App\Models;

use App\Core\Model;

class MembershipModel extends Model {
    private static bool $pagosTableChecked = false;

    public function ensurePagosTable(): void {
        if (self::$pagosTableChecked) {
            return;
        }
        self::$pagosTableChecked = true;
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS `pagos` (
              `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
              `usuario_id` INT UNSIGNED NOT NULL,
              `unidad` TINYINT UNSIGNED NOT NULL DEFAULT 2,
              `monto` DECIMAL(10,2) NOT NULL,
              `metodo_pago` ENUM('spei','tarjeta') NOT NULL,
              `referencia` VARCHAR(100) NOT NULL,
              `estado` ENUM('pendiente','aprobado','rechazado') NOT NULL DEFAULT 'pendiente',
              `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `fecha_revision` DATETIME NULL DEFAULT NULL,
              `revisado_por` INT UNSIGNED NULL DEFAULT NULL,
              `notas` VARCHAR(255) NULL DEFAULT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_pagos_referencia` (`referencia`),
              KEY `idx_pagos_usuario_id` (`usuario_id`),
              KEY `idx_pagos_estado` (`estado`),
              CONSTRAINT `fk_pagos_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT activa, tipo_membresia, fecha_inicio, fecha_vencimiento 
            FROM membresias 
            WHERE usuario_id = ?
        ");
        $stmt->execute([$userId]);
        $membresia = $stmt->fetch();

        if (!$membresia) {
            $stmt = $this->db->prepare("
                INSERT INTO membresias (usuario_id, activa, tipo_membresia, fecha_inicio, fecha_vencimiento) 
                VALUES (?, 1, 'gratis', NOW(), DATE_ADD(NOW(), INTERVAL 1 MONTH))
                ON DUPLICATE KEY UPDATE activa = 1
            ");
            $stmt->execute([$userId]);
            $membresia = [
                'activa'            => 1,
                'tipo_membresia'    => 'gratis',
                'fecha_inicio'      => date('Y-m-d H:i:s'),
                'fecha_vencimiento' => date('Y-m-d H:i:s', strtotime('+1 month'))
            ];
        }

        return $membresia;
    }

    public function getAllWithUsers(): array {
        $stmt = $this->db->query("
            SELECT m.id, m.usuario_id, m.activa, m.tipo_membresia, m.fecha_inicio, m.fecha_vencimiento,
                   u.nombre AS usuario_nombre, u.email AS usuario_email
            FROM membresias m
            INNER JOIN usuarios u ON u.id = m.usuario_id
            WHERE u.eliminado_en IS NULL
            ORDER BY m.fecha_inicio DESC, m.id DESC
        ");
        return $stmt->fetchAll() ?: [];
    }

    public function countActive(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM membresias WHERE activa = 1");
        return (int)$stmt->fetchColumn();
    }

    public function updateById(int $id, string $tipo, bool $activa, ?string $fechaVencimiento): bool {
        $stmt = $this->db->prepare("
            UPDATE membresias
            SET tipo_membresia = ?, activa = ?, fecha_vencimiento = ?
            WHERE id = ?
        ");
        return $stmt->execute([$tipo, $activa ? 1 : 0, $fechaVencimiento, $id]);
    }

    public function updateMembership(int $userId, string $tipo, ?string $fechaVencimiento = null): bool {
        $fechaVencimiento = $fechaVencimiento
            ?? date('Y-m-d H:i:s', strtotime($tipo === 'gratis' ? '+1 month' : '+1 year'));

        $existe = $this->db->prepare("SELECT COUNT(*) FROM membresias WHERE usuario_id = ?");
        $existe->execute([$userId]);
        if ((int)$existe->fetchColumn() > 0) {
            $stmt = $this->db->prepare("
                UPDATE membresias
                SET tipo_membresia = ?, activa = 1, fecha_vencimiento = ?
                WHERE usuario_id = ?
            ");
            return $stmt->execute([$tipo, $fechaVencimiento, $userId]);
        }

        $stmt = $this->db->prepare("
            INSERT INTO membresias (usuario_id, activa, tipo_membresia, fecha_inicio, fecha_vencimiento)
            VALUES (?, 1, ?, NOW(), ?)
        ");
        return $stmt->execute([$userId, $tipo, $fechaVencimiento]);
    }

    public function crearSolicitudPago(int $userId, int $unidad, float $monto, string $metodo, string $referencia): int {
        $this->ensurePagosTable();
        $stmt = $this->db->prepare("
            INSERT INTO pagos (usuario_id, unidad, monto, metodo_pago, referencia, estado)
            VALUES (?, ?, ?, ?, ?, 'pendiente')
        ");
        $stmt->execute([$userId, $unidad, $monto, $metodo, $referencia]);
        return (int)$this->lastInsertId();
    }

    public function referenciaPagoExiste(string $referencia): bool {
        $this->ensurePagosTable();
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM pagos WHERE referencia = ?");
        $stmt->execute([$referencia]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function obtenerPagoPorId(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM pagos WHERE id = ?");
        $stmt->execute([$id]);
        $pago = $stmt->fetch();
        return $pago ?: null;
    }

    public function obtenerPagosPendientes(): array {
        $this->ensurePagosTable();
        $stmt = $this->db->query("
            SELECT p.id, p.usuario_id, p.unidad, p.monto, p.metodo_pago, p.referencia, p.estado, p.fecha_creacion,
                   u.nombre AS usuario_nombre, u.email AS usuario_email
            FROM pagos p
            INNER JOIN usuarios u ON u.id = p.usuario_id
            WHERE p.estado = 'pendiente'
            ORDER BY p.fecha_creacion DESC, p.id DESC
        ");
        return $stmt->fetchAll() ?: [];
    }

    public function obtenerUnidadesPagadas(int $userId): array {
        $this->ensurePagosTable();
        $stmt = $this->db->prepare("
            SELECT DISTINCT unidad
            FROM pagos
            WHERE usuario_id = ? AND estado = 'aprobado' AND unidad BETWEEN 2 AND 12
            ORDER BY unidad
        ");
        $stmt->execute([$userId]);
        $unidades = [];
        foreach ($stmt->fetchAll() as $pago) {
            $unidades[] = (int)$pago['unidad'];
        }
        return $unidades;
    }

    public function actualizarEstadoPago(int $id, string $estado, int $revisadoPor, string $notas = ''): bool {
        $stmt = $this->db->prepare("
            UPDATE pagos
            SET estado = ?, fecha_revision = NOW(), revisado_por = ?, notas = ?
            WHERE id = ? AND estado = 'pendiente'
        ");
        return $stmt->execute([$estado, $revisadoPor, $notas, $id]);
    }
}
