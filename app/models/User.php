<?php

class User {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getConnection();
    }

    /**
     * Find a user by their email address.
     *
     * @param string $email
     * @return mixed The user data as an associative array or false if not found.
     */
    public function findByEmail($email) {
        try {
            $stmt = $this->pdo->prepare("SELECT user_id, email, password_hash, role, is_active FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            // In a real app, you would log this error.
            error_log($e->getMessage());
            return false;
        }
    }

    /**
     * Creates a new user and an associated runner profile in a transaction.
     *
     * @param array $userData Associative array with 'email', 'password_hash', 'role'.
     * @param array $runnerData Associative array with 'first_name', 'last_name', 'date_of_birth', 'gender', 'citizen_id', 'phone', 'address', 'is_disabled'.
     * @return bool True on success, false on failure.
     */
    public function createUserAndRunner(array $userData, array $runnerData): bool {
        $this->pdo->beginTransaction();
        try {
            // 1. Create user
            $stmt = $this->pdo->prepare("INSERT INTO users (email, password_hash, role) VALUES (:email, :password_hash, :role)");
            $stmt->execute([
                'email' => $userData['email'],
                'password_hash' => $userData['password_hash'],
                'role' => $userData['role'] ?? 'RUNNER' // Default to RUNNER if not provided
            ]);
            $userId = $this->pdo->lastInsertId();

            // 2. Create runner profile
            $stmt = $this->pdo->prepare("
                INSERT INTO runner (user_id, first_name, last_name, date_of_birth, gender, citizen_id, phone, email, address, is_disabled)
                VALUES (:user_id, :first_name, :last_name, :date_of_birth, :gender, :citizen_id, :phone, :email, :address, :is_disabled)
            ");
            $stmt->execute([
                'user_id' => $userId,
                'first_name' => $runnerData['first_name'],
                'last_name' => $runnerData['last_name'],
                'date_of_birth' => $runnerData['date_of_birth'],
                'gender' => $runnerData['gender'],
                'citizen_id' => $runnerData['citizen_id'],
                'phone' => $runnerData['phone'],
                'email' => $userData['email'], // Use user email for runner email
                'address' => $runnerData['address'],
                'is_disabled' => $runnerData['is_disabled'] ?? 0
            ]);

            $this->pdo->commit();
            return true;

        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Error creating user and runner: " . $e->getMessage());
            return false;
        }
    } // ADDED THIS MISSING CLOSING BRACE

    /**
     * Updates the last_login_at timestamp for a given user.
     *
     * @param int $userId
     * @return bool True on success, false on failure.
     */
    public function updateLastLoginTime(int $userId): bool {
        try {
            $stmt = $this->pdo->prepare("UPDATE users SET last_login_at = NOW() WHERE user_id = :user_id");
            return $stmt->execute(['user_id' => $userId]);
        } catch (PDOException $e) {
            error_log("Error updating last login time for user ID {$userId}: " . $e->getMessage());
            return false;
        }
    }
}
