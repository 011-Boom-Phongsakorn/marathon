<?php

class AgeGroupModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getAgeGroupsByCategoryIdAndGender($categoryId, $gender, $runnerAge) {
        try {
            // Adjust gender to 'M' or 'F' as per age_group table
            $genderCode = strtoupper(substr($gender, 0, 1)); 
            
            $stmt = $this->pdo->prepare("
                SELECT * FROM age_group 
                WHERE category_id = :category_id 
                AND gender = :gender_code
                AND :runner_age BETWEEN min_age AND max_age
                ORDER BY min_age
            ");
            $stmt->execute([
                'category_id' => $categoryId,
                'gender_code' => $genderCode,
                'runner_age' => $runnerAge
            ]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting age groups by category, gender, and age: " . $e->getMessage());
            return [];
        }
    }

    public function getAllAgeGroups() {
        try {
            $stmt = $this->pdo->query("SELECT * FROM age_group ORDER BY category_id, min_age");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all age groups: " . $e->getMessage());
            return [];
        }
    }
}
