<?php

class ShippingOptionModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAllShippingOptions() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM shipping_option ORDER BY option_name ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all shipping options: " . $e->getMessage());
            return [];
        }
    }
    
    public function getShippingOptionById($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM shipping_option WHERE option_id = :option_id");
            $stmt->execute(['option_id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting shipping option by ID: " . $e->getMessage());
            return false;
        }
    }

    public function createShippingOption($optionName, $price) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO shipping_option (option_name, price) VALUES (:option_name, :price)");
            return $stmt->execute(['option_name' => $optionName, 'price' => $price]);
        } catch (PDOException $e) {
            error_log("Error creating shipping option: " . $e->getMessage());
            return false;
        }
    }

    public function updateShippingOption($id, $optionName, $price) {
        try {
            $stmt = $this->pdo->prepare("UPDATE shipping_option SET option_name = :option_name, price = :price WHERE option_id = :option_id");
            return $stmt->execute(['option_name' => $optionName, 'price' => $price, 'option_id' => $id]);
        } catch (PDOException $e) {
            error_log("Error updating shipping option: " . $e->getMessage());
            return false;
        }
    }

    public function deleteShippingOption($id) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM shipping_option WHERE option_id = :option_id");
            return $stmt->execute(['option_id' => $id]);
        } catch (PDOException $e) {
            error_log("Error deleting shipping option: " . $e->getMessage());
            return false;
        }
    }
}
