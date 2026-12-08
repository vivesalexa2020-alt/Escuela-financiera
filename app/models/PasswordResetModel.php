<?php
namespace App\Models;

use App\Core\Model;

class PasswordResetModel extends Model {
    public function create(string $email, string $tokenHash, int $ttlMinutes = 30): bool {
        $this->beginTransaction();
        try {
            $del = $this->db->prepare("DELETE FROM password_resets WHERE email = ?");
            $del->execute([$email]);

            $ins = $this->db->prepare("
                INSERT INTO password_resets (email, token, fecha_creacion, fecha_expiracion, usado)
                VALUES (?, ?, NOW(), DATE_ADD(NOW(), INTERVAL ? MINUTE), 0)
            ");
            $ins->execute([$email, $tokenHash, max(1, $ttlMinutes)]);

            $this->commit();
            return true;
        } catch (\Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    public function findValid(string $email, string $tokenHash): ?array {
        $stmt = $this->db->prepare("
            SELECT id
            FROM password_resets
            WHERE email = ? AND token = ? AND usado = 0 AND fecha_expiracion > NOW()
            ORDER BY id DESC
            LIMIT 1
        ");
        $stmt->execute([$email, $tokenHash]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function markUsed(int $id): bool {
        $stmt = $this->db->prepare("UPDATE password_resets SET usado = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function deleteByEmail(string $email): void {
        $stmt = $this->db->prepare("DELETE FROM password_resets WHERE email = ?");
        $stmt->execute([$email]);
    }
}
