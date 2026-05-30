<?php
// ============================================================
// PawsHome - Favorites Model
// ============================================================

require_once __DIR__ . '/../database/Database.php';

class Favorite {
    private Database $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getUserFavorites(int $userId): array {
        return $this->db->fetchAll(
            "SELECT p.*, f.created_at as favorited_at
             FROM favorites f
             JOIN pets p ON f.pet_id = p.id
             WHERE f.user_id = ?
             ORDER BY f.created_at DESC",
            [$userId]
        );
    }

    public function isFavorite(int $userId, int $petId): bool {
        return $this->db->count(
            "SELECT COUNT(*) FROM favorites WHERE user_id = ? AND pet_id = ?",
            [$userId, $petId]
        ) > 0;
    }

    public function toggle(int $userId, int $petId): array {
        if ($this->isFavorite($userId, $petId)) {
            $this->db->execute("DELETE FROM favorites WHERE user_id = ? AND pet_id = ?", [$userId, $petId]);
            return ['action' => 'removed'];
        } else {
            $this->db->insert("INSERT INTO favorites (user_id, pet_id) VALUES (?, ?)", [$userId, $petId]);
            return ['action' => 'added'];
        }
    }
}
