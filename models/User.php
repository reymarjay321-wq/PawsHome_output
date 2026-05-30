<?php
// ============================================================
// PawsHome - User Model
// ============================================================

require_once __DIR__ . '/../database/Database.php';

class User {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(int $page = 1, string $search = ''): array {
        $where = '1=1';
        $params = [];
        if ($search) {
            $where = "(name LIKE ? OR email LIKE ?)";
            $params = ["%$search%", "%$search%"];
        }
        $offset = ($page - 1) * ITEMS_PER_PAGE;
        return $this->db->fetchAll(
            "SELECT id, name, email, phone, is_active, created_at FROM users WHERE $where ORDER BY created_at DESC LIMIT " . ITEMS_PER_PAGE . " OFFSET $offset",
            $params
        );
    }

    public function getCount(string $search = ''): int {
        if ($search) {
            return $this->db->count("SELECT COUNT(*) FROM users WHERE name LIKE ? OR email LIKE ?", ["%$search%", "%$search%"]);
        }
        return $this->db->count("SELECT COUNT(*) FROM users");
    }

    public function getById(int $id): array|false {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function findByEmail(string $email): array|false {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function create(array $data): int {
        $hash = password_hash($data['password'], PASSWORD_BCRYPT);
        return $this->db->insert(
            "INSERT INTO users (name, email, password, phone, address) VALUES (?, ?, ?, ?, ?)",
            [$data['name'], $data['email'], $hash, $data['phone'] ?? null, $data['address'] ?? null]
        );
    }

    public function update(int $id, array $data): int {
        $fields = [];
        $params = [];
        foreach (['name','phone','address','avatar','is_active'] as $f) {
            if (isset($data[$f])) { $fields[] = "$f = ?"; $params[] = $data[$f]; }
        }
        if (isset($data['password']) && $data['password']) {
            $fields[] = "password = ?";
            $params[] = password_hash($data['password'], PASSWORD_BCRYPT);
        }
        if (empty($fields)) return 0;
        $params[] = $id;
        return $this->db->execute("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?", $params);
    }

    public function delete(int $id): int {
        return $this->db->execute("DELETE FROM users WHERE id = ?", [$id]);
    }

    public function toggleStatus(int $id): bool {
        $user = $this->getById($id);
        if (!$user) return false;
        $this->db->execute("UPDATE users SET is_active = ? WHERE id = ?", [!$user['is_active'], $id]);
        return true;
    }

    public function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }
}
