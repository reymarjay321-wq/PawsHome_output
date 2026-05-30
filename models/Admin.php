<?php
// ============================================================
// PawsHome - Admin Model
// ============================================================

require_once __DIR__ . '/../database/Database.php';

class Admin {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(): array {
        return $this->db->fetchAll("SELECT id, name, email, created_at FROM admins ORDER BY id ASC");
    }

    public function getById(int $id): array|false {
        return $this->db->fetch("SELECT * FROM admins WHERE id = ?", [$id]);
    }

    public function findByEmail(string $email): array|false {
        return $this->db->fetch("SELECT * FROM admins WHERE email = ?", [$email]);
    }

    public function create(array $data): int {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->db->insert(
            "INSERT INTO admins (name, email, password) VALUES (?, ?, ?)",
            [$data['name'], $data['email'], $hash]
        );
    }

    public function update(int $id, array $data): int {
        $fields = [];
        $params = [];
        foreach (['name', 'email'] as $f) {
            if (!empty($data[$f])) { $fields[] = "$f = ?"; $params[] = $data[$f]; }
        }
        if (!empty($data['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (empty($fields)) return 0;
        $params[] = $id;
        return $this->db->execute(
            "UPDATE admins SET " . implode(', ', $fields) . " WHERE id = ?",
            $params
        );
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}
