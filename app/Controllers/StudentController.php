<?php
namespace App\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Security;
use App\Models\Student;
use App\Models\Fee;
use App\Models\Complaint;
use App\Models\Leave;

class StudentController {
    
    private $student_id;
    private $student_info;

    public function __construct() {
        AuthHelper::requireRole('student');
        
        $studentModel = new Student();
        $this->student_info = $studentModel->getStudentByUserId($_SESSION['user_id']);
        if ($this->student_info) {
            $this->student_id = $this->student_info['id'];
        } else {
            // Student profile not found for this user
            die("Student profile not found. Please contact admin.");
        }
    }

    public function dashboard() {
        $currentPage = 'dashboard';
        $feeModel = new Fee();
        $leaveModel = new Leave();
        
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'pay_fee') {
                    $fee_id = (int)$_POST['fee_id'];
                    $amount = (float)$_POST['amount'];
                    
                    if ($feeModel->payFee($fee_id, $amount)) {
                        $success = "Payment of ₹" . number_format($amount, 2) . " successful!";
                    } else {
                        $error = "Payment failed. Please try again.";
                    }
                }
            }
        }
        
        $total_pending = $feeModel->getTotalPending($this->student_id);
        
        $db = (new \App\Config\Database())->getConnection();
        
        $stmt_paid = $db->prepare("SELECT SUM(amount_paid) as total_paid FROM fees WHERE student_id = :id");
        $stmt_paid->execute([':id' => $this->student_id]);
        $row_paid = $stmt_paid->fetch(\PDO::FETCH_ASSOC);
        $total_paid = $row_paid['total_paid'] ?? 0;
        
        // Get current student's actual status
        $stmt = $db->prepare("SELECT status FROM attendance WHERE student_id = :id AND date = CURRENT_DATE");
        $stmt->execute([':id' => $this->student_id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        $current_student_status = $row ? $row['status'] : 'Present'; // Default to Present if not explicitly marked Absent

        // Get all members (limit 20 as requested) with status
        $stmt = $db->query("
            SELECT s.first_name, s.last_name, r.block, r.room_number,
                   (CASE 
                        WHEN a.status IS NOT NULL THEN a.status 
                        WHEN l.id IS NOT NULL THEN 'Absent' 
                        ELSE 'Present' 
                    END) as attendance_status
            FROM students s
            LEFT JOIN rooms r ON s.room_id = r.id
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = CURRENT_DATE
            LEFT JOIN leaves l ON s.id = l.student_id AND l.status = 'approved' AND CURRENT_DATE >= l.leave_date AND CURRENT_DATE <= l.return_date
            ORDER BY s.first_name
            LIMIT 20
        ");
        $all_members = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Get block-wise attendance
        $stmt = $db->query("
            SELECT r.block, 
                   SUM(CASE WHEN a.status = 'Absent' OR (a.status IS NULL AND l.id IS NOT NULL) THEN 1 ELSE 0 END) as absent_count,
                   SUM(CASE WHEN a.status = 'Present' OR (a.status IS NULL AND l.id IS NULL) THEN 1 ELSE 0 END) as present_count
            FROM students s
            INNER JOIN rooms r ON s.room_id = r.id
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = CURRENT_DATE
            LEFT JOIN leaves l ON s.id = l.student_id AND l.status = 'approved' AND CURRENT_DATE >= l.leave_date AND CURRENT_DATE <= l.return_date
            WHERE r.block IN ('A', 'B', 'C', 'D')
            GROUP BY r.block
        ");
        $block_attendance = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $blocks_data = [
            'A' => ['present' => 0, 'absent' => 0], 
            'B' => ['present' => 0, 'absent' => 0], 
            'C' => ['present' => 0, 'absent' => 0], 
            'D' => ['present' => 0, 'absent' => 0]
        ];
        foreach ($block_attendance as $row) {
            $block = strtoupper($row['block']);
            if (isset($blocks_data[$block])) {
                $blocks_data[$block]['present'] = $row['present_count'];
                $blocks_data[$block]['absent'] = $row['absent_count'];
            }
        }

        // Start date: 2026-07-23
        $start_date = new \DateTime('2026-07-23');
        $end_date = new \DateTime(date('Y-m-d'));
        
        $attendance_history = [];
        
        // Fetch all attendance records for this student
        $stmt = $db->prepare("SELECT date, status FROM attendance WHERE student_id = :id");
        $stmt->execute([':id' => $this->student_id]);
        $db_records = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $db_records[$row['date']] = $row['status'];
        }

        // Fetch all approved leaves for this student to fallback if not in attendance table
        $stmt = $db->prepare("SELECT leave_date, return_date FROM leaves WHERE student_id = :id AND status = 'approved'");
        $stmt->execute([':id' => $this->student_id]);
        $leaves_history = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Loop through dates
        while ($start_date <= $end_date) {
            $date_str = $start_date->format('Y-m-d');
            $status = 'Present'; // Default automatic status
            
            if (isset($db_records[$date_str])) {
                $status = $db_records[$date_str];
            } else {
                foreach ($leaves_history as $leave) {
                    if ($date_str >= $leave['leave_date'] && $date_str <= $leave['return_date']) {
                        $status = 'Absent';
                        break;
                    }
                }
            }
            
            $attendance_history[] = [
                'date' => $date_str,
                'day' => $start_date->format('l'),
                'status' => $status
            ];
            $start_date->modify('+1 day');
        }
        $attendance_history = array_reverse($attendance_history);

        $student_info = [
            'name' => $this->student_info['first_name'] . ' ' . $this->student_info['last_name'],
            'room' => $this->student_info['room_number'] ? $this->student_info['block'] . '-' . $this->student_info['room_number'] : 'Unallocated',
            'status' => $current_student_status,
            'pending_dues' => $total_pending,
            'total_paid' => $total_paid,
            'all_members' => $all_members,
            'blocks_data' => $blocks_data,
            'attendance_history' => $attendance_history
        ];

        $fees = $feeModel->getFeesByStudentId($this->student_id);
        $csrf_token = Security::generateCsrfToken();

        require_once __DIR__ . '/../Views/student/dashboard.php';
    }

    public function fees() {
        $currentPage = 'fees';
        $feeModel = new Fee();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'pay_fee') {
                    $fee_id = (int)$_POST['fee_id'];
                    $amount = (float)$_POST['amount'];
                    
                    if ($feeModel->payFee($fee_id, $amount)) {
                        $success = "Payment of ₹" . number_format($amount, 2) . " successful!";
                    } else {
                        $error = "Payment failed. Please try again.";
                    }
                }
            }
        }

        $fees = $feeModel->getFeesByStudentId($this->student_id);
        
        $db = (new \App\Config\Database())->getConnection();
        $stmt = $db->prepare("SELECT SUM(amount_due - amount_paid) as total_pending, SUM(amount_paid) as total_paid FROM fees WHERE student_id = :id");
        $stmt->execute([':id' => $this->student_id]);
        $totals = $stmt->fetch(\PDO::FETCH_ASSOC);
        $total_pending = $totals['total_pending'] ?: 0;
        $total_paid = $totals['total_paid'] ?: 0;
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/student/fees.php';
    }

    public function complaints() {
        $currentPage = 'complaints';
        $complaintModel = new Complaint();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $category = Security::sanitizeInput($_POST['category']);
                $description = Security::sanitizeInput($_POST['description']);
                if ($complaintModel->createComplaint($this->student_id, $category, $description)) {
                    $success = "Complaint registered successfully.";
                } else {
                    $error = "Failed to register complaint.";
                }
            }
        }

        $complaints = $complaintModel->getComplaintsByStudentId($this->student_id);
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/student/complaints.php';
    }

    public function leaves() {
        $currentPage = 'leaves';
        $leaveModel = new Leave();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $leave_date = Security::sanitizeInput($_POST['leave_date']);
                $return_date = Security::sanitizeInput($_POST['return_date']);
                $reason = Security::sanitizeInput($_POST['reason']);
                $destination = Security::sanitizeInput($_POST['destination'] ?? '');
                $emergency_contact = Security::sanitizeInput($_POST['emergency_contact'] ?? '');
                
                // Calculate total days
                $start = new \DateTime($leave_date);
                $end = new \DateTime($return_date);
                $diff = $start->diff($end);
                $total_days = $diff->days + 1; // +1 to include both start and end days
                
                // Handle Document Upload
                $document_path = null;
                if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = __DIR__ . '/../../public/assets/uploads/leaves/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    $file_ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
                    $allowed_exts = ['jpg', 'jpeg', 'png', 'pdf'];
                    
                    if (in_array($file_ext, $allowed_exts)) {
                        $document_path = uniqid('leave_doc_') . '.' . $file_ext;
                        move_uploaded_file($_FILES['document']['tmp_name'], $upload_dir . $document_path);
                    }
                }
                
                if (strtotime($return_date) < strtotime($leave_date)) {
                    $error = "Return date must be at or after leave date.";
                } else {
                    if ($leaveModel->requestLeave($this->student_id, $leave_date, $return_date, $reason, $total_days, $destination, $emergency_contact, $document_path)) {
                        $success = "Leave request submitted successfully.";
                    } else {
                        $error = "Failed to submit leave request.";
                    }
                }
            }
        }

        $leaves = $leaveModel->getLeavesByStudentId($this->student_id);
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/student/leaves.php';
    }

    public function idcard() {
        $currentPage = 'idcard';
        // Only get the currently logged-in student's info
        $students = [$this->student_info];
        
        require_once __DIR__ . '/../Views/student/idcard.php';
    }

    public function food() {
        $currentPage = 'food';
        $error = '';
        $success = '';
        $complaintModel = new Complaint();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $category = 'Food';
                $description = Security::sanitizeInput($_POST['description']);
                if ($complaintModel->createComplaint($this->student_id, $category, $description)) {
                    $success = "Food complaint registered successfully. The Warden has been notified.";
                } else {
                    $error = "Failed to register complaint.";
                }
            }
        }

        $menuFile = __DIR__ . '/../Config/menu.json';
        $menuData = json_decode(file_get_contents($menuFile), true);

        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/student/food.php';
    }

    public function attendance() {
        $currentPage = 'attendance';
        
        $db = (new \App\Config\Database())->getConnection();
        
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'mark_present') {
                    $date = date('Y-m-d');
                    $stmt = $db->prepare("
                        INSERT INTO attendance (student_id, date, status) 
                        VALUES (:student_id, :date, 'Present')
                        ON DUPLICATE KEY UPDATE status = 'Present'
                    ");
                    if ($stmt->execute([':student_id' => $this->student_id, ':date' => $date])) {
                        $success = "Today's attendance marked successfully.";
                    } else {
                        $error = "Failed to mark attendance.";
                    }
                }
            }
        }
        
        $stmt = $db->prepare("SELECT status FROM attendance WHERE student_id = :id AND date = CURRENT_DATE");
        $stmt->execute([':id' => $this->student_id]);
        $today_record = $stmt->fetch(\PDO::FETCH_ASSOC);
        $today_status_explicit = $today_record ? $today_record['status'] : null;
        
        // Start date: 2026-07-23
        $start_date = new \DateTime('2026-07-23');
        $end_date = new \DateTime(date('Y-m-d'));
        
        $attendance_history = [];
        
        // Fetch all attendance records for this student
        $stmt = $db->prepare("SELECT date, status, check_in_time, check_out_time, remarks FROM attendance WHERE student_id = :id");
        $stmt->execute([':id' => $this->student_id]);
        $db_records = [];
        while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
            $db_records[$row['date']] = $row;
        }

        // Fetch all approved leaves for this student to fallback if not in attendance table
        $stmt = $db->prepare("SELECT leave_date, return_date FROM leaves WHERE student_id = :id AND status = 'approved'");
        $stmt->execute([':id' => $this->student_id]);
        $leaves = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Loop through dates
        while ($start_date <= $end_date) {
            $date_str = $start_date->format('Y-m-d');
            
            $status = 'Present'; // Default automatic status
            
            $check_in = null;
            $check_out = null;
            $remarks = null;

            if (isset($db_records[$date_str])) {
                $status = $db_records[$date_str]['status'];
                $check_in = $db_records[$date_str]['check_in_time'];
                $check_out = $db_records[$date_str]['check_out_time'];
                $remarks = $db_records[$date_str]['remarks'];
            } else {
                // Check if on leave
                foreach ($leaves as $leave) {
                    if ($date_str >= $leave['leave_date'] && $date_str <= $leave['return_date']) {
                        $status = 'On Leave';
                        break;
                    }
                }
            }
            
            $attendance_history[] = [
                'date' => $date_str,
                'day' => $start_date->format('l'), // Day of week
                'status' => $status,
                'check_in_time' => $check_in,
                'check_out_time' => $check_out,
                'remarks' => $remarks
            ];
            
            $start_date->modify('+1 day');
        }
        
        // Reverse to show latest first
        $attendance_history = array_reverse($attendance_history);

        // Fetch all members attendance for today (like in dashboard)
        $stmt = $db->query("
            SELECT s.first_name, s.last_name, r.block, r.room_number,
                   (CASE 
                        WHEN a.status IS NOT NULL THEN a.status 
                        WHEN l.id IS NOT NULL THEN 'Absent' 
                        ELSE 'Present' 
                    END) as attendance_status
            FROM students s
            LEFT JOIN rooms r ON s.room_id = r.id
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = CURRENT_DATE
            LEFT JOIN leaves l ON s.id = l.student_id AND l.status = 'approved' AND CURRENT_DATE >= l.leave_date AND CURRENT_DATE <= l.return_date
            ORDER BY s.first_name
            LIMIT 20
        ");
        $all_members = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $stmt = $db->query("
            SELECT r.block, 
                   SUM(CASE WHEN a.status = 'Absent' OR (a.status IS NULL AND l.id IS NOT NULL) THEN 1 ELSE 0 END) as absent_count,
                   SUM(CASE WHEN a.status = 'Present' OR (a.status IS NULL AND l.id IS NULL) THEN 1 ELSE 0 END) as present_count
            FROM students s
            INNER JOIN rooms r ON s.room_id = r.id
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = CURRENT_DATE
            LEFT JOIN leaves l ON s.id = l.student_id AND l.status = 'approved' AND CURRENT_DATE >= l.leave_date AND CURRENT_DATE <= l.return_date
            WHERE r.block IN ('A', 'B', 'C', 'D')
            GROUP BY r.block
        ");
        $block_attendance = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $blocks_data = [
            'A' => ['present' => 0, 'absent' => 0], 
            'B' => ['present' => 0, 'absent' => 0], 
            'C' => ['present' => 0, 'absent' => 0], 
            'D' => ['present' => 0, 'absent' => 0]
        ];
        foreach ($block_attendance as $row) {
            $block = strtoupper($row['block']);
            if (isset($blocks_data[$block])) {
                $blocks_data[$block]['present'] = $row['present_count'];
                $blocks_data[$block]['absent'] = $row['absent_count'];
            }
        }

        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/student/attendance.php';
    }
}
?>
