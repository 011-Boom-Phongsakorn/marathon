<?php

class RegistrationModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function getRegistrationsByRunnerId($runnerId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT r.*, rc.category_name, so.option_name as shipping_name, so.price as shipping_price,
                       ag.label as age_group_label, ag.gender as age_group_gender,
                       (SELECT payment_date FROM payment WHERE registration_id = r.registration_id ORDER BY payment_date DESC LIMIT 1) as last_payment_date
                FROM registration r
                JOIN race_category rc ON r.category_id = rc.category_id
                JOIN shipping_option so ON r.shipping_id = so.option_id
                JOIN age_group ag ON r.age_group_id = ag.group_id
                WHERE r.runner_id = :runner_id
                ORDER BY r.registration_date DESC
            ");
            $stmt->execute(['runner_id' => $runnerId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting registrations by runner ID: " . $e->getMessage());
            return [];
        }
    }

    public function createRegistration($data) {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO registration (
                    runner_id, category_id, runner_type, shirt_size, 
                    price, shipping_id, total_amount, payment_status, registration_date
                ) VALUES (
                    :runner_id, :category_id, :runner_type, :shirt_size, 
                    :price, :shipping_id, :total_amount, :payment_status, NOW()
                )
            ");
            return $stmt->execute($data);
        } catch (PDOException $e) {
            error_log("Error creating registration: " . $e->getMessage());
            return false;
        }
    }

    // Admin specific methods
    public function getTotalRegistrations() {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM registration");
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error getting total registrations: " . $e->getMessage());
            return 0;
        }
    }

    public function getRegistrationCountsByStatus() {
        try {
            $stmt = $this->pdo->query("SELECT payment_status, COUNT(*) as count FROM registration GROUP BY payment_status");
            $counts = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $counts[$row['payment_status']] = $row['count'];
            }
            return $counts;
        } catch (PDOException $e) {
            error_log("Error getting registration counts by status: " . $e->getMessage());
            return [];
        }
    }

    public function getAllRegistrations($filterStatus = null) {
        try {
            $sql = "
                SELECT 
                    reg.*, 
                    rc.category_name, 
                    so.option_name as shipping_option_name,
                    CONCAT(ru.first_name, ' ', ru.last_name) as runner_full_name,
                    ru.email as runner_email
                FROM registration reg
                JOIN race_category rc ON reg.category_id = rc.category_id
                JOIN shipping_option so ON reg.shipping_id = so.option_id
                JOIN runner ru ON reg.runner_id = ru.runner_id
            ";
            $params = [];
            if ($filterStatus) {
                $sql .= " WHERE reg.payment_status = :status";
                $params['status'] = $filterStatus;
            }
            $sql .= " ORDER BY reg.registration_date DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting all registrations: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRegistrationById($registrationId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    reg.*, 
                    rc.category_name, 
                    so.option_name as shipping_option_name,
                    CONCAT(ru.first_name, ' ', ru.last_name) as runner_full_name,
                    ru.email as runner_email
                FROM registration reg
                JOIN race_category rc ON reg.category_id = rc.category_id
                JOIN shipping_option so ON reg.shipping_id = so.option_id
                JOIN runner ru ON reg.runner_id = ru.runner_id
                WHERE reg.registration_id = :registration_id
            ");
            $stmt->execute(['registration_id' => $registrationId]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error getting registration by ID: " . $e->getMessage());
            return false;
        }
    }

    public function updateRegistration($registrationId, $data) {
        try {
            $fields = [];
            $params = ['registration_id' => $registrationId];
            
            if (isset($data['payment_status'])) {
                $fields[] = "payment_status = :payment_status";
                $params['payment_status'] = $data['payment_status'];
            }
            if (isset($data['bib_number'])) {
                $fields[] = "bib_number = :bib_number";
                $params['bib_number'] = $data['bib_number'];
            }
            // Add other updatable fields as needed

            if (empty($fields)) {
                return false; // No fields to update
            }

            $sql = "UPDATE registration SET " . implode(', ', $fields) . " WHERE registration_id = :registration_id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);

        } catch (PDOException $e) {
            error_log("Error updating registration: " . $e->getMessage());
            return false;
        }
    }

    public function getParticipantCountsByCategory() {
        try {
            $stmt = $this->pdo->query("
                SELECT rc.category_id, rc.category_name, COUNT(r.registration_id) as participant_count
                FROM race_category rc
                LEFT JOIN registration r ON rc.category_id = r.category_id AND r.payment_status = 'PAID'
                GROUP BY rc.category_id, rc.category_name
                ORDER BY rc.category_name
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error getting participant counts by category: " . $e->getMessage());
            return [];
        }
    }

    public function getPaidParticipantsByCategoryId($categoryId, $searchTerm = null) {
        try {
            $sql = "
                SELECT 
                    reg.registration_id,
                    reg.shirt_size,
                    reg.runner_type,
                    CONCAT(ru.first_name, ' ', ru.last_name) as runner_name,
                    ru.gender as runner_gender,
                    ru.date_of_birth,
                    ag.label as age_group_label
                FROM registration reg
                JOIN runner ru ON reg.runner_id = ru.runner_id
                JOIN age_group ag ON reg.age_group_id = ag.group_id
                WHERE reg.category_id = :category_id AND reg.payment_status = 'PAID'
            ";
            $params = ['category_id' => $categoryId];

            if ($searchTerm) {
                $sql .= " AND CONCAT(ru.first_name, ' ', ru.last_name) LIKE :search_term";
                $params['search_term'] = '%' . $searchTerm . '%';
            }

            $sql .= " ORDER BY runner_name";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting paid participants by category ID: " . $e->getMessage());
            return [];
        }
    }
}

