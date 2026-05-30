<?php
// ============================================================
// PawsHome - Adoption Request Model
// ============================================================

require_once __DIR__ . '/../database/Database.php';

class AdoptionRequest {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll(array $filters = [], int $page = 1): array {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = "ar.status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['user_id'])) {
            $where[] = "ar.user_id = ?";
            $params[] = $filters['user_id'];
        }

        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * ITEMS_PER_PAGE;

        return $this->db->fetchAll(
            "SELECT ar.*, u.name as user_name, u.email as user_email, p.name as pet_name, p.image as pet_image, p.category
             FROM adoption_requests ar
             JOIN users u ON ar.user_id = u.id
             JOIN pets p ON ar.pet_id = p.id
             WHERE $whereStr
             ORDER BY ar.created_at DESC
             LIMIT " . ITEMS_PER_PAGE . " OFFSET $offset",
            $params
        );
    }

    public function getCount(array $filters = []): int {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['status'])) {
            $where[] = "status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['user_id'])) {
            $where[] = "user_id = ?";
            $params[] = $filters['user_id'];
        }
        return $this->db->count("SELECT COUNT(*) FROM adoption_requests WHERE " . implode(' AND ', $where), $params);
    }

    public function getById(int $id): array|false {
        return $this->db->fetch(
            "SELECT ar.*, u.name as user_name, u.email as user_email, u.phone as user_phone,
                    p.name as pet_name, p.image as pet_image, p.category, p.breed
             FROM adoption_requests ar
             JOIN users u ON ar.user_id = u.id
             JOIN pets p ON ar.pet_id = p.id
             WHERE ar.id = ?",
            [$id]
        );
    }

    public function getStats(): array {
        return [
            'total'     => $this->db->count("SELECT COUNT(*) FROM adoption_requests"),
            'pending'   => $this->db->count("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Pending'"),
            'approved'  => $this->db->count("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Approved'"),
            'completed' => $this->db->count("SELECT COUNT(*) FROM adoption_requests WHERE status = 'Completed'"),
        ];
    }

    public function create(array $data): int|false {
        // Check if already requested
        $exists = $this->db->count(
            "SELECT COUNT(*) FROM adoption_requests WHERE user_id = ? AND pet_id = ? AND status IN ('Pending','Approved')",
            [$data['user_id'], $data['pet_id']]
        );
        if ($exists) return false;

        return $this->db->insert(
            "INSERT INTO adoption_requests (user_id, pet_id, message, living_situation, has_other_pets, has_children)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$data['user_id'], $data['pet_id'], $data['message'] ?? null,
             $data['living_situation'] ?? null, $data['has_other_pets'] ?? 0, $data['has_children'] ?? 0]
        );
    }

    public function updateStatus(int $id, string $status, int $adminId, string $notes = ''): int {
        $result = $this->db->execute(
            "UPDATE adoption_requests SET status = ?, admin_notes = ?, reviewed_by = ?, reviewed_at = NOW() WHERE id = ?",
            [$status, $notes, $adminId, $id]
        );

        // If approved, update pet status to Pending
        if ($status === 'Approved') {
            $req = $this->db->fetch("SELECT pet_id FROM adoption_requests WHERE id = ?", [$id]);
            if ($req) {
                $this->db->execute("UPDATE pets SET adoption_status = 'Pending' WHERE id = ?", [$req['pet_id']]);
            }
        }
        // If completed, mark pet as Adopted
        if ($status === 'Completed') {
            $req = $this->db->fetch("SELECT pet_id FROM adoption_requests WHERE id = ?", [$id]);
            if ($req) {
                $this->db->execute("UPDATE pets SET adoption_status = 'Adopted' WHERE id = ?", [$req['pet_id']]);
            }
        }

        return $result;
    }

    public function delete(int $id): int {
        return $this->db->execute("DELETE FROM adoption_requests WHERE id = ?", [$id]);
    }
}
