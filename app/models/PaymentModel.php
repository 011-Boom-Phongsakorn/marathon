<?php

class PaymentModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function createPayment($registrationId, $amount, $method = 'Admin Recorded') {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO payment (registration_id, amount, payment_method, payment_date)
                VALUES (:registration_id, :amount, :payment_method, NOW())
            ");
            return $stmt->execute([
                'registration_id' => $registrationId,
                'amount' => $amount,
                'payment_method' => $method
            ]);
        } catch (PDOException $e) {
            error_log("Error creating payment record: " . $e->getMessage());
            return false;
        }
    }
    
    public function getPaymentsByRegistrationId($registrationId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM payment WHERE registration_id = :registration_id ORDER BY payment_date DESC");
            $stmt->execute(['registration_id' => $registrationId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getting payments for registration: " . $e->getMessage());
            return [];
        }
    }
}
