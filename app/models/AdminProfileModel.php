<?php

class AdminProfileModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAdminProfileByUserId($userId) {
        try {
            $stmt = $this->pdo->prepare("SELECT admin_id, full_name, permission FROM admin_profile WHERE user_id = :user_id");
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting admin profile by user ID: " . $e->getMessage());
            return false;
        }
    }
}
