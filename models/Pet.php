<?php
// ============================================================
// PawsHome - Pet Model
// ============================================================

require_once __DIR__ . '/../database/Database.php';

class Pet {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // Get all pets with optional filters
    public function getAll(array $filters = [], int $page = 1, int $limit = ITEMS_PER_PAGE): array {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(p.name LIKE ? OR p.breed LIKE ? OR p.description LIKE ?)";
            $s = "%{$filters['search']}%";
            $params = array_merge($params, [$s, $s, $s]);
        }
        if (!empty($filters['category'])) {
            $where[] = "p.category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['status'])) {
            $where[] = "p.adoption_status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['gender'])) {
            $where[] = "p.gender = ?";
            $params[] = $filters['gender'];
        }

        $whereStr = implode(' AND ', $where);
        $offset = ($page - 1) * $limit;

        $sql = "SELECT p.*, a.name as added_by FROM pets p 
                LEFT JOIN admins a ON p.created_by = a.id
                WHERE $whereStr 
                ORDER BY p.created_at DESC 
                LIMIT $limit OFFSET $offset";

        return $this->db->fetchAll($sql, $params);
    }

    // Get total count for pagination
    public function getCount(array $filters = []): int {
        $where = ['1=1'];
        $params = [];

        if (!empty($filters['search'])) {
            $where[] = "(name LIKE ? OR breed LIKE ? OR description LIKE ?)";
            $s = "%{$filters['search']}%";
            $params = array_merge($params, [$s, $s, $s]);
        }
        if (!empty($filters['category'])) {
            $where[] = "category = ?";
            $params[] = $filters['category'];
        }
        if (!empty($filters['status'])) {
            $where[] = "adoption_status = ?";
            $params[] = $filters['status'];
        }
        if (!empty($filters['gender'])) {
            $where[] = "gender = ?";
            $params[] = $filters['gender'];
        }

        $whereStr = implode(' AND ', $where);
        return $this->db->count("SELECT COUNT(*) FROM pets WHERE $whereStr", $params);
    }

    // Get single pet by ID
    public function getById(int $id): array|false {
        return $this->db->fetch("SELECT * FROM pets WHERE id = ?", [$id]);
    }

    // Get featured pets
    public function getFeatured(int $limit = 6): array {
        return $this->db->fetchAll(
            "SELECT * FROM pets WHERE is_featured = 1 AND adoption_status = 'Available' ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }

    // Get stats for dashboard
    public function getStats(): array {
        return [
            'total'     => $this->db->count("SELECT COUNT(*) FROM pets"),
            'available' => $this->db->count("SELECT COUNT(*) FROM pets WHERE adoption_status = 'Available'"),
            'adopted'   => $this->db->count("SELECT COUNT(*) FROM pets WHERE adoption_status = 'Adopted'"),
            'pending'   => $this->db->count("SELECT COUNT(*) FROM pets WHERE adoption_status = 'Pending'"),
        ];
    }

    // Category breakdown
    public function getCategoryStats(): array {
        return $this->db->fetchAll(
            "SELECT category, COUNT(*) as count FROM pets GROUP BY category ORDER BY count DESC"
        );
    }

    // Create new pet
    public function create(array $data): int {
        $sql = "INSERT INTO pets (name, breed, age, gender, category, description, image, vaccination_status, adoption_status, is_featured, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        return $this->db->insert($sql, [
            $data['name'], $data['breed'], $data['age'], $data['gender'],
            $data['category'], $data['description'], $data['image'] ?? 'default.jpg',
            $data['vaccination_status'], $data['adoption_status'],
            $data['is_featured'] ?? 0, $data['created_by'] ?? null
        ]);
    }

    // Update pet
    public function update(int $id, array $data): int {
        $fields = [];
        $params = [];
        $allowed = ['name','breed','age','gender','category','description','image','vaccination_status','adoption_status','is_featured'];

        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = ?";
                $params[] = $data[$field];
            }
        }

        if (empty($fields)) return 0;
        $params[] = $id;

        return $this->db->execute(
            "UPDATE pets SET " . implode(', ', $fields) . " WHERE id = ?",
            $params
        );
    }

    // Delete pet
    public function delete(int $id): int {
        // Get image to delete file
        $pet = $this->getById($id);
        if ($pet && $pet['image'] !== 'default.jpg') {
            $path = UPLOAD_PATH . $pet['image'];
            if (file_exists($path)) @unlink($path);
        }
        return $this->db->execute("DELETE FROM pets WHERE id = ?", [$id]);
    }

    // Delete multiple
    public function deleteMultiple(array $ids): int {
        foreach ($ids as $id) {
            $this->delete((int)$id);
        }
        return count($ids);
    }

    // Increment view count
    public function incrementViews(int $id): void {
        $this->db->execute("UPDATE pets SET views = views + 1 WHERE id = ?", [$id]);
    }

    // Recent pets for dashboard
    public function getRecent(int $limit = 5): array {
        return $this->db->fetchAll(
            "SELECT * FROM pets ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }
}
