<?php

class Auth {
    
    /**
     * Redirects to the login page if the user is not authenticated.
     */
    public static function requireLogin() {
        if (!isset($_SESSION['user_id'])) {
            self::redirect('/marathon/public/login');
        }
    }

    /**
     * Checks if the user is logged in and has the specified role.
     * If not, it redirects them or shows an access denied message.
     *
     * @param string $role The required role (e.g., 'ADMIN', 'RUNNER').
     */
    public static function requireRole($role) {
        // First, ensure the user is logged in.
        self::requireLogin();

        // Then, check if the role matches.
        if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $role) {
            // Logged in, but wrong role. Show a forbidden page.
            http_response_code(403);
            // You can create a fancy 403.php view for this
            die('Access Denied: You do not have permission to access this page.');
        }
    }
    
    /**
     * Utility function for redirection.
     * @param string $path The path to redirect to.
     */
    private static function redirect($path) {
        header("Location: " . $path);
        exit();
    }
}
