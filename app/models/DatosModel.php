<?php
namespace App\Models;

use App\Core\Model;

class DatosModel extends Model {
    public function ensureTable(): void {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS datos_estudiante (
                usuario_id INT UNSIGNED NOT NULL PRIMARY KEY,
                metas_json MEDIUMTEXT NULL,
                retos_json MEDIUMTEXT NULL,
                retos_eliminados_json MEDIUMTEXT NULL,
                deudas_json MEDIUMTEXT NULL,
                actualizado TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                CONSTRAINT fk_datos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function getByUser(int $userId): ?array {
        $this->ensureTable();
        $stmt = $this->db->prepare("
            SELECT metas_json, retos_json, retos_eliminados_json, deudas_json, actualizado
            FROM datos_estudiante WHERE usuario_id = ? LIMIT 1
        ");
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function guardar(int $userId, ?array $metas, ?array $retos, ?array $retosEliminados, ?array $deudas): bool {
        $this->ensureTable();
        $stmt = $this->db->prepare("
            INSERT INTO datos_estudiante (usuario_id, metas_json, retos_json, retos_eliminados_json, deudas_json)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                metas_json = VALUES(metas_json),
                retos_json = VALUES(retos_json),
                retos_eliminados_json = VALUES(retos_eliminados_json),
                deudas_json = VALUES(deudas_json)
        ");
        return $stmt->execute([
            $userId,
            $metas === null ? null : json_encode($metas),
            $retos === null ? null : json_encode($retos),
            $retosEliminados === null ? null : json_encode($retosEliminados),
            $deudas === null ? null : json_encode($deudas),
        ]);
    }
}
