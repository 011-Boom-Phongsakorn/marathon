<?php

class AuthController extends Controller {

    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Display the login form.
     */
    public function showLoginForm() {
        // Data to pass to the view, e.g., error messages
        $data = [
            'error' => $_SESSION['error'] ?? null,
            'success' => $_SESSION['success'] ?? null,
        ];
        unset($_SESSION['error'], $_SESSION['success']); // Clear messages after displaying

        $this->render('auth/login', $data, 'main');
    }

    /**
     * Handle the login request.
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /marathon/public/login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Email and password are required.';
            header('Location: /marathon/public/login');
            exit;
        }

        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            if (!$user['is_active']) {
                $_SESSION['error'] = 'Your account is inactive. Please contact support.';
                header('Location: /marathon/public/login');
                exit;
            }

            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            // Store user data in session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            // Update last login time
            $this->userModel->updateLastLoginTime($user['user_id']);

            // Redirect based on role
            if ($user['role'] === 'ADMIN') {
                header('Location: /marathon/public/admin/dashboard');
            } elseif ($user['role'] === 'RUNNER') {
                header('Location: /marathon/public/runner/dashboard');
            } else {
                // Fallback for other roles or no role
                header('Location: /marathon/public/login');
            }
            exit;

        } else {
            $_SESSION['error'] = 'Invalid email or password.';
            header('Location: /marathon/public/login');
            exit;
        }
    }

    /**
     * Handle the logout request.
     */
    public function logout() {
        // Unset all of the session variables.
        $_SESSION = [];

        // If it's desired to kill the session, also delete the session cookie.
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Finally, destroy the session.
        session_destroy();

        header('Location: /marathon/public/login');
        exit;
    }

    /**
     * Display the registration form.
     */
    public function showRegisterForm() {
        $data = [
            'error' => $_SESSION['error'] ?? null,
            'old_input' => $_SESSION['old_input'] ?? [],
        ];
        unset($_SESSION['error'], $_SESSION['old_input']);

        $this->render('auth/register', $data, 'main');
    }

    /**
     * Handle the registration request.
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /marathon/public/register');
            exit;
        }

        $input = filter_input_array(INPUT_POST, [
            'email' => FILTER_VALIDATE_EMAIL,
            'password' => FILTER_UNSAFE_RAW,
            'confirm_password' => FILTER_UNSAFE_RAW,
            'first_name' => FILTER_UNSAFE_RAW,
            'last_name' => FILTER_UNSAFE_RAW,
            'date_of_birth' => FILTER_UNSAFE_RAW,
            'gender' => FILTER_UNSAFE_RAW,
            'citizen_id' => FILTER_UNSAFE_RAW,
            'phone' => FILTER_UNSAFE_RAW,
            'address' => FILTER_UNSAFE_RAW,
            'is_disabled' => FILTER_VALIDATE_BOOLEAN,
        ]);

        // Store old input to repopulate form
        $_SESSION['old_input'] = $input;

        $errors = [];

        // Basic validation
        if (!$input['email']) {
            $errors[] = 'Valid email is required.';
        } elseif ($this->userModel->findByEmail($input['email'])) {
            $errors[] = 'Email already registered.';
        }
        if (empty($input['password']) || strlen($input['password']) < 6) {
            $errors[] = 'Password is required and must be at least 6 characters.';
        }
        if ($input['password'] !== $input['confirm_password']) {
            $errors[] = 'Passwords do not match.';
        }
        if (empty($input['first_name'])) {
            $errors[] = 'First name is required.';
        }
        if (empty($input['last_name'])) {
            $errors[] = 'Last name is required.';
        }
        if (empty($input['date_of_birth'])) {
            $errors[] = 'Date of birth is required.';
        }
        if (empty($input['gender']) || !in_array($input['gender'], ['Male', 'Female'])) {
            $errors[] = 'Gender is required and must be Male or Female.';
        }
        if (empty($input['phone'])) {
            $errors[] = 'Phone number is required.';
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode('<br>', $errors);
            header('Location: /marathon/public/register');
            exit;
        }

        // Hash password
        $passwordHash = password_hash($input['password'], PASSWORD_BCRYPT);

        $userData = [
            'email' => $input['email'],
            'password_hash' => $passwordHash,
            'role' => 'RUNNER',
        ];

        $runnerData = [
            'first_name' => $input['first_name'],
            'last_name' => $input['last_name'],
            'date_of_birth' => $input['date_of_birth'],
            'gender' => $input['gender'],
            'citizen_id' => $input['citizen_id'] ?? null, // Optional
            'phone' => $input['phone'],
            'address' => $input['address'] ?? null, // Optional
            'is_disabled' => (bool)($input['is_disabled'] ?? false),
        ];

        if ($this->userModel->createUserAndRunner($userData, $runnerData)) {
            // Auto-login the new user
            $newUser = $this->userModel->findByEmail($input['email']);
            session_regenerate_id(true);
            $_SESSION['user_id'] = $newUser['user_id'];
            $_SESSION['user_email'] = $newUser['email'];
            $_SESSION['user_role'] = $newUser['role'];

            $_SESSION['success'] = 'Account created successfully! Welcome to your dashboard.';
            header('Location: /marathon/public/runner/dashboard');
            exit;
        } else {
            $_SESSION['error'] = 'Account registration failed. Please try again.';
            header('Location: /marathon/public/register');
            exit;
        }
    }
}
