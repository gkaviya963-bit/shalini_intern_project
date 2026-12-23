<?php
namespace App\Controllers;

use App\Models\User;
use App\Helpers\Security;
use App\Helpers\AuthHelper;

class AuthController {
    
    public function login() {
        // If already logged in, redirect to dashboard
        if (AuthHelper::isLoggedIn()) {
            AuthHelper::redirectBasedOnRole();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf_token = $_POST['csrf_token'] ?? '';
            
            if (!Security::verifyCsrfToken($csrf_token)) {
                $error = "Invalid CSRF token. Please try again.";
            } else {
                $username = Security::sanitizeInput($_POST['username'] ?? '');
                $password = $_POST['password'] ?? ''; // Don't sanitize passwords, it can break them

                if (empty($username) || empty($password)) {
                    $error = "Please fill in all fields.";
                } else {
                    $userModel = new User();
                    $result = $userModel->login($username, $password);

                    if ($result === "account_inactive") {
                        $error = "Your account is not active. Please contact administrator.";
                    } elseif (is_array($result)) {
                        // Login successful
                        $_SESSION['user_id'] = $result['id'];
                        $_SESSION['username'] = $result['username'];
                        $_SESSION['role'] = $result['role'];
                        
                        if ($result['role'] === 'student') {
                            require_once __DIR__ . '/../Models/Student.php';
                            $studentModel = new \App\Models\Student();
                            $studentInfo = $studentModel->getStudentByUserId($result['id']);
                            if ($studentInfo) {
                                $_SESSION['student_name'] = $studentInfo['first_name'] . ' ' . $studentInfo['last_name'];
                                $_SESSION['room_number'] = $studentInfo['room_number'] ? $studentInfo['block'] . '-' . $studentInfo['room_number'] : 'Unallocated';
                                $_SESSION['photo'] = $studentInfo['photo'] ?? 'default_avatar.png';
                            }
                        }

                        AuthHelper::redirectBasedOnRole();
                    } else {
                        $error = "Invalid username or password.";
                    }
                }
            }
        }

        $csrf_token = Security::generateCsrfToken();
        
        require_once __DIR__ . '/../Models/Room.php';
        $roomModel = new \App\Models\Room();
        $rooms = $roomModel->getAllRooms();
        $available_rooms_count = 0;
        foreach($rooms as $r) {
            if($r['status'] === 'available') $available_rooms_count++;
        }

        // Load View
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header("Location: /shalini_internship/auth/login");
        exit;
    }
}
?>
