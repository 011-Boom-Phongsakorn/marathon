<?php

class PriceRateModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAllPriceRates() {
        try {
            $stmt = $this->pdo->query("SELECT pr.*, rc.category_name 
                                       FROM price_rate pr
                                       JOIN race_category rc ON pr.category_id = rc.category_id
                                       ORDER BY rc.category_name, pr.runner_type");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all price rates: " . $e->getMessage());
            return [];
        }
    }

    public function getPriceRate($categoryId, $runnerType) {
        try {
            $stmt = $this->pdo->prepare("SELECT price FROM price_rate WHERE category_id = :category_id AND runner_type = :runner_type");
            $stmt->execute([
                'category_id' => $categoryId,
                'runner_type' => $runnerType
            ]);
            return $stmt->fetchColumn(); // Fetches just the 'price' value
        } catch (PDOException $e) {
            error_log("Error getting price rate: " . $e->getMessage());
            return false;
        }
    }
    
    public function getPriceRateById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM price_rate WHERE price_rate_id = :price_rate_id");
            $stmt->execute(['price_rate_id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting price rate by ID: " . $e->getMessage());
            return false;
        }
    }

    public function getPriceRatesByCategoryId($categoryId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM price_rate WHERE category_id = :category_id ORDER BY runner_type");
            $stmt->execute(['category_id' => $categoryId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting price rates by category ID: " . $e->getMessage());
            return [];
        }
    }

    public function createPriceRate($categoryId, $runnerType, $price) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO price_rate (category_id, runner_type, price) VALUES (:category_id, :runner_type, :price)");
            return $stmt->execute(['category_id' => $categoryId, 'runner_type' => $runnerType, 'price' => $price]);
        } catch (PDOException $e) {
            error_log("Error creating price rate: " . $e->getMessage());
            return false;
        }
    }

    public function updatePriceRate($id, $price) {
        try {
            $stmt = $this->pdo->prepare("UPDATE price_rate SET price = :price WHERE price_rate_id = :price_rate_id");
            return $stmt->execute(['price' => $price, 'price_rate_id' => $id]);
        } catch (PDOException $e) {
            error_log("Error updating price rate: " . $e->getMessage());
            return false;
        }
    }

    public function deletePriceRate($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM price_rate WHERE price_rate_id = :price_rate_id");
            return $stmt->execute(['price_rate_id' => $id]);
        } catch (PDOException $e) {
            error_log("Error deleting price rate: " . $e->getMessage());
            return false;
        }
    }
}
