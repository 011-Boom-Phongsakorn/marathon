<?php

class RunnerModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getRunnerByUserId($userId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT r.*, u.email 
                FROM runner r 
                JOIN users u ON r.user_id = u.user_id 
                WHERE r.user_id = :user_id
            ");
            $stmt->execute(['user_id' => $userId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting runner by user ID: " . $e->getMessage());
            return false;
        }
    }

    public function getTotalRunners() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM runner");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error getting total runners: " . $e->getMessage());
            return 0;
        }
    }
    public function getAllRunners() {
        try {
            $stmt = $this->pdo->query("
                SELECT r.*, u.email 
                FROM runner r 
                JOIN users u ON r.user_id = u.user_id 
                ORDER BY r.first_name, r.last_name
            ");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all runners: " . $e->getMessage());
            return [];
        }
    }

    public function getRunnerById($runnerId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT r.*, u.email 
                FROM runner r 
                JOIN users u ON r.user_id = u.user_id 
                WHERE r.runner_id = :runner_id
            ");
            $stmt->execute(['runner_id' => $runnerId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting runner by ID: " . $e->getMessage());
            return false;
        }
    }
}
