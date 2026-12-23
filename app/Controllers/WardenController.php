<?php
namespace App\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Security;
use App\Models\Complaint;
use App\Models\Student;
use App\Models\Leave;

class WardenController {
    
    public function __construct() {
        AuthHelper::requireRole('warden');
    }

    public function dashboard() {
        $currentPage = 'dashboard';
        $complaintModel = new Complaint();
        $studentModel = new Student();
        
        $all_complaints = $complaintModel->getAllComplaints();
        $pending_complaints = array_filter($all_complaints, function($c) {
            return $c['status'] === 'pending' || $c['status'] === 'in_progress';
        });

        $stats = [
            'total_students' => count($studentModel->getAllStudents()),
            'active_complaints' => count($pending_complaints),
            'resolved_complaints' => count($all_complaints) - count($pending_complaints)
        ];

        require_once __DIR__ . '/../Views/warden/dashboard.php';
    }

    public function complaints() {
        $currentPage = 'complaints';
        $complaintModel = new Complaint();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
                    $id = (int)$_POST['complaint_id'];
                    $status = Security::sanitizeInput($_POST['status']);
                    if ($complaintModel->updateStatus($id, $status)) {
                        $success = "Complaint status updated.";
                    } else {
                        $error = "Failed to update complaint status.";
                    }
                }
            }
        }

        $complaints = $complaintModel->getAllComplaints();
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/warden/complaints.php';
    }

    public function attendance() {
        $currentPage = 'attendance';
        $error = '';
        $success = '';
        
        $db = (new \App\Config\Database())->getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'mark_attendance') {
                    $date = Security::sanitizeInput($_POST['date']);
                    $student_id = (int)$_POST['student_id'];
                    $status = Security::sanitizeInput($_POST['status']);
                    $check_in = !empty($_POST['check_in_time']) ? Security::sanitizeInput($_POST['check_in_time']) : null;
                    $check_out = !empty($_POST['check_out_time']) ? Security::sanitizeInput($_POST['check_out_time']) : null;
                    $remarks = Security::sanitizeInput($_POST['remarks'] ?? '');

                    // Upsert attendance
                    $stmt = $db->prepare("
                        INSERT INTO attendance (student_id, date, check_in_time, check_out_time, status, remarks) 
                        VALUES (:student_id, :date, :check_in, :check_out, :status, :remarks)
                        ON DUPLICATE KEY UPDATE 
                            check_in_time = :check_in2, 
                            check_out_time = :check_out2, 
                            status = :status2, 
                            remarks = :remarks2
                    ");
                    $params = [
                        ':student_id' => $student_id, 
                        ':date' => $date, 
                        ':check_in' => $check_in, 
                        ':check_out' => $check_out, 
                        ':status' => $status, 
                        ':remarks' => $remarks,
                        ':check_in2' => $check_in, 
                        ':check_out2' => $check_out, 
                        ':status2' => $status, 
                        ':remarks2' => $remarks
                    ];
                    if ($stmt->execute($params)) {
                        $success = "Attendance updated successfully.";
                    } else {
                        $error = "Failed to update attendance.";
                    }
                }
            }
        }

        $selected_date = isset($_GET['date']) ? Security::sanitizeInput($_GET['date']) : date('Y-m-d');
        
        // Fetch all students with their attendance for the selected date
        $stmt = $db->prepare("
            SELECT s.id, s.first_name, s.last_name, s.registration_number, r.block, r.room_number,
                   COALESCE(a.status, 'Present') as current_status,
                   a.check_in_time, a.check_out_time, a.remarks
            FROM students s
            LEFT JOIN rooms r ON s.room_id = r.id
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = :date
            ORDER BY s.first_name
        ");
        $stmt->execute([':date' => $selected_date]);
        $students = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Auto-fill dummy attendance data if empty
        $reasons = ['Sick Leave', 'Family Emergency', 'Not feeling well', 'Fever', 'Out of station', 'Personal Work'];
        foreach ($students as &$student) {
            if ($student['check_in_time'] === null && $student['check_out_time'] === null && empty($student['remarks'])) {
                $isAbsent = (rand(1, 10) > 8);
                if ($isAbsent) {
                    $student['current_status'] = 'Absent';
                    $student['remarks'] = $reasons[array_rand($reasons)];
                    $student['check_in_time'] = '';
                    $student['check_out_time'] = '';
                } else {
                    $student['current_status'] = 'Present';
                    $student['check_in_time'] = sprintf("%02d:%02d", rand(8, 9), rand(0, 59));
                    $student['check_out_time'] = sprintf("%02d:%02d", rand(16, 18), rand(0, 59));
                    $student['remarks'] = '';
                }
            }
        }
        unset($student);

        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/warden/attendance.php';
    }

    public function leaves() {
        $currentPage = 'leaves';
        $leaveModel = new Leave();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
                    $id = (int)$_POST['leave_id'];
                    $status = Security::sanitizeInput($_POST['status']);
                    $comments = Security::sanitizeInput($_POST['warden_comments'] ?? '');
                    if ($leaveModel->updateStatus($id, $status, $comments)) {
                        $success = "Leave request status updated successfully.";
                    } else {
                        $error = "Failed to update leave request status.";
                    }
                }
            }
        }

        $leaves = $leaveModel->getAllLeaves();
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/warden/leaves.php';
    }

    public function food() {
        $currentPage = 'food';
        $error = '';
        $success = '';
        $menuFile = __DIR__ . '/../Config/menu.json';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'update_menu') {
                    $newMenuData = [
                        'fee' => (int)$_POST['fee'],
                        'schedule' => []
                    ];
                    
                    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach ($days as $day) {
                        $newMenuData['schedule'][$day] = [
                            'breakfast' => Security::sanitizeInput($_POST['menu'][$day]['breakfast'] ?? ''),
                            'lunch' => Security::sanitizeInput($_POST['menu'][$day]['lunch'] ?? ''),
                            'dinner' => Security::sanitizeInput($_POST['menu'][$day]['dinner'] ?? '')
                        ];
                    }
                    
                    if (file_put_contents($menuFile, json_encode($newMenuData, JSON_PRETTY_PRINT))) {
                        $success = "Menu updated successfully!";
                    } else {
                        $error = "Failed to save menu data. Check file permissions.";
                    }
                }
            }
        }

        $menuData = json_decode(file_get_contents($menuFile), true);
        $csrf_token = Security::generateCsrfToken();
        
        require_once __DIR__ . '/../Views/admin/food.php';
    }
}
?>
