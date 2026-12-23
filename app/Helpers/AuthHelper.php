<?php
namespace App\Helpers;

class AuthHelper {
    
    // Check if user is logged in
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Require Login - redirect to login page if not logged in
    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: /shalini_internship/auth/login"); // Adjust base URL as needed based on dev env
            exit;
        }
    }

    // Check if user has specific role
    public static function hasRole($role) {
        return isset($_SESSION['role']) && $_SESSION['role'] === $role;
    }

    // Require specific role - redirect to dashboard if unauthorized
    public static function requireRole($role) {
        self::requireLogin();
        if (!self::hasRole($role)) {
            // Redirect based on their actual role
            self::redirectBasedOnRole();
        }
    }

    // Redirect user to their respective dashboard based on role
    public static function redirectBasedOnRole() {
        if (!isset($_SESSION['role'])) {
            header("Location: /shalini_internship/auth/login");
            exit;
        }

        switch ($_SESSION['role']) {
            case 'superadmin':
                header("Location: /shalini_internship/admin/dashboard");
                break;
            case 'warden':
                header("Location: /shalini_internship/warden/dashboard");
                break;
            case 'student':
                header("Location: /shalini_internship/student/dashboard");
                break;
            case 'parent':
                header("Location: /shalini_internship/parent/dashboard");
                break;
            default:
                header("Location: /shalini_internship/auth/login");
                break;
        }
        exit;
    }

    // Get current logged-in user ID
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
}
?>
