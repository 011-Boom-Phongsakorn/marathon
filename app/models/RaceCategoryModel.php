<?php

class RaceCategoryModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAllCategories() {
        try {
            $stmt = $this->pdo->query("SELECT category_id, category_name, distance_km, start_time, time_limit, giveaway_type FROM race_category ORDER BY category_name ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all race categories: " . $e->getMessage());
            return [];
        }
    }
    
    public function getCategoryById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT category_id, category_name, distance_km, start_time, time_limit, giveaway_type FROM race_category WHERE category_id = :category_id");
            $stmt->execute(['category_id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting race category by ID: " . $e->getMessage());
            return false;
        }
    }

    public function createCategory($categoryName, $distanceKm, $startTime, $timeLimit, $giveawayType) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO race_category (category_name, distance_km, start_time, time_limit, giveaway_type) VALUES (:category_name, :distance_km, :start_time, :time_limit, :giveaway_type)");
            return $stmt->execute([
                'category_name' => $categoryName,
                'distance_km' => $distanceKm,
                'start_time' => $startTime,
                'time_limit' => $timeLimit,
                'giveaway_type' => $giveawayType
            ]);
        } catch (PDOException $e) {
            error_log("Error creating race category: " . $e->getMessage());
            return false;
        }
    }

    public function updateCategory($id, $categoryName, $distanceKm, $startTime, $timeLimit, $giveawayType) {
        try {
            $stmt = $this->pdo->prepare("UPDATE race_category SET category_name = :category_name, distance_km = :distance_km, start_time = :start_time, time_limit = :time_limit, giveaway_type = :giveaway_type WHERE category_id = :category_id");
            return $stmt->execute([
                'category_name' => $categoryName,
                'distance_km' => $distanceKm,
                'start_time' => $startTime,
                'time_limit' => $timeLimit,
                'giveaway_type' => $giveawayType,
                'category_id' => $id
            ]);
        } catch (PDOException $e) {
            error_log("Error updating race category: " . $e->getMessage());
            return false;
        }
    }

    public function deleteCategory($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM race_category WHERE category_id = :category_id");
            return $stmt->execute(['category_id' => $id]);
        } catch (PDOException $e) {
            error_log("Error deleting race category: " . $e->getMessage());
            return false;
        }
    }
}
