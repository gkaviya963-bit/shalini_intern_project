<?php
namespace App\Controllers;

use App\Helpers\AuthHelper;
use App\Helpers\Security;
use App\Models\Room;
use App\Models\Leave;

class AdminController {
    
    public function __construct() {
        // Protect all admin routes
        AuthHelper::requireRole('superadmin');
    }

    public function dashboard() {
        $currentPage = 'dashboard';
        
        // Example stats data
        $total_students = count((new \App\Models\Student())->getAllStudents());
        $pending_complaints = count(array_filter((new \App\Models\Complaint())->getAllComplaints(), fn($c) => $c['status'] === 'pending'));
        
        $roomModel = new \App\Models\Room();
        $rooms = $roomModel->getAllRooms();
        $total_rooms = count($rooms);
        $available_rooms = 0;
        $occupied_rooms = 0;
        $total_beds = 0;
        $occupied_beds = 0;
        
        $block_stats = [
            'A' => ['occupied' => 0, 'available' => 0],
            'B' => ['occupied' => 0, 'available' => 0],
            'C' => ['occupied' => 0, 'available' => 0],
            'D' => ['occupied' => 0, 'available' => 0]
        ];

        foreach($rooms as $r) {
            $total_beds += $r['capacity'];
            $occupied_beds += $r['occupancy'];
            
            $block = strtoupper($r['block']);
            if (!isset($block_stats[$block])) {
                $block_stats[$block] = ['occupied' => 0, 'available' => 0];
            }
            if($r['occupancy'] == 0) {
                $available_rooms++;
            } else {
                $occupied_rooms++;
            }
            
            // Calculate by members (students) and beds instead of just room count
            $block_stats[$block]['occupied'] += $r['occupancy'];
            $block_stats[$block]['available'] += ($r['capacity'] - $r['occupancy']);
        }

        $total_vacancy = $total_beds - $occupied_beds;

        $stats = [
            'total_students' => $total_students, // essentially occupied_beds
            'total_rooms' => $total_rooms,
            'total_beds' => $total_beds,
            'total_vacancy' => $total_vacancy,
            'occupied_rooms' => $occupied_rooms,
            'available_rooms' => $available_rooms,
            'occupied_beds' => $occupied_beds,
            'pending_complaints' => $pending_complaints,
            'revenue_this_month' => $total_students * 5000
        ];

        // Fetch recent complaints for Recent Activity section
        $all_complaints = (new \App\Models\Complaint())->getAllComplaints();
        $recent_activity = array_slice($all_complaints, 0, 5);

        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function complaints() {
        $currentPage = 'complaints';
        $complaintModel = new \App\Models\Complaint();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
            $complaint_id = $_POST['complaint_id'];
            $status = $_POST['status'];
            $complaintModel->updateStatus($complaint_id, $status);
        }
        
        $complaints = $complaintModel->getAllComplaints();
        require_once __DIR__ . '/../Views/admin/complaints.php';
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

    public function rooms() {
        $currentPage = 'rooms';
        $roomModel = new Room();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf_token = $_POST['csrf_token'] ?? '';
            if (!Security::verifyCsrfToken($csrf_token)) {
                $error = "Invalid request.";
            } else {
                if (isset($_POST['action'])) {
                    if ($_POST['action'] === 'add') {
                        $data = [
                            'block' => Security::sanitizeInput($_POST['block']),
                            'floor' => (int)$_POST['floor'],
                            'room_number' => Security::sanitizeInput($_POST['room_number']),
                            'capacity' => (int)$_POST['capacity'],
                            'type' => Security::sanitizeInput($_POST['type']),
                            'price_per_month' => (float)$_POST['price_per_month'],
                            'status' => 'available'
                        ];

                        if ($roomModel->createRoom($data)) {
                            $success = "Room added successfully.";
                        } else {
                            $error = "Failed to add room. Room might already exist.";
                        }
                    } elseif ($_POST['action'] === 'delete') {
                        $id = (int)$_POST['room_id'];
                        if ($roomModel->deleteRoom($id)) {
                            $success = "Room deleted successfully.";
                        } else {
                            $error = "Failed to delete room.";
                        }
                    }
                }
            }
        }

        $rooms = $roomModel->getAllRooms();
        
        $studentModel = new \App\Models\Student();
        $all_students = $studentModel->getAllStudents();
        $room_occupants = [];
        foreach($all_students as $s) {
            if (!empty($s['room_id'])) {
                $room_occupants[$s['room_id']][] = $s['first_name'] . ' ' . $s['last_name'];
            }
        }

        $csrf_token = Security::generateCsrfToken();

        require_once __DIR__ . '/../Views/admin/rooms.php';
    }

    public function allotment() {
        $currentPage = 'allotment';
        $studentModel = new \App\Models\Student();
        $roomModel = new Room();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'allocate') {
                    $student_id = (int)$_POST['student_id'];
                    $room_id = (int)$_POST['room_id'];
                    
                    $db = (new \App\Config\Database())->getConnection();
                    $stmt = $db->prepare("UPDATE students SET room_id = :room_id WHERE id = :student_id");
                    if($stmt->execute([':room_id' => $room_id, ':student_id' => $student_id])) {
                        $success = "Room allocated successfully!";
                    } else {
                        $error = "Failed to allocate room.";
                    }
                }
            }
        }

        $all_students = $studentModel->getAllStudents();
        $unallocated_students = array_filter($all_students, fn($s) => empty($s['room_id']));
        
        $rooms = $roomModel->getAllRooms();
        $available_rooms = array_filter($rooms, fn($r) => $r['status'] === 'available' && $r['occupancy'] < $r['capacity']);
        
        $csrf_token = Security::generateCsrfToken();
        require_once __DIR__ . '/../Views/admin/allotment.php';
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

    public function fees() {
        $currentPage = 'fees';
        $feeModel = new \App\Models\Fee();
        $studentModel = new \App\Models\Student();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action'])) {
                    if ($_POST['action'] === 'generate_fee') {
                        $student_id = (int)$_POST['student_id'];
                        $amount_due = (float)$_POST['amount_due'];
                        $due_date = Security::sanitizeInput($_POST['due_date']);
                        
                        if ($feeModel->createFee($student_id, $amount_due, 0, $due_date, 'pending')) {
                            $success = "Fee invoice generated successfully!";
                        } else {
                            $error = "Failed to generate fee invoice.";
                        }
                    } elseif ($_POST['action'] === 'update_payment') {
                        $fee_id = (int)$_POST['fee_id'];
                        $amount_paid = (float)$_POST['amount_paid'];
                        
                        if ($feeModel->payFee($fee_id, $amount_paid)) {
                            $success = "Payment updated successfully!";
                        } else {
                            $error = "Failed to update payment.";
                        }
                    }
                }
            }
        }

        $all_fees = $feeModel->getAllFees();
        $students = $studentModel->getAllStudents();
        $csrf_token = Security::generateCsrfToken();
        
        // Calculate totals
        $total_pending = 0;
        $total_collected = 0;
        foreach($all_fees as $f) {
            $total_collected += $f['amount_paid'];
            if($f['status'] !== 'paid') {
                $total_pending += ($f['amount_due'] - $f['amount_paid']);
            }
        }
        $total_expected = $total_collected + $total_pending;
        
        require_once __DIR__ . '/../Views/admin/fees.php';
    }

    public function receipt() {
        $fee_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (!$fee_id) {
            die("Invalid Request.");
        }
        
        $feeModel = new \App\Models\Fee();
        $fee = $feeModel->getFeeById($fee_id);
        
        if (!$fee) {
            die("Receipt not found.");
        }
        
        require_once __DIR__ . '/../Views/admin/receipt.php';
    }

    public function students() {
        $currentPage = 'students';
        $studentModel = new \App\Models\Student();
        $roomModel = new Room();
        $error = '';
        $success = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (Security::verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                if (isset($_POST['action']) && $_POST['action'] === 'register') {
                    
                    // Handle File Upload
                    $photo_name = 'default_avatar.png';
                    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/../../public/assets/uploads/';
                        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
                        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif'];
                        
                        if (in_array($file_ext, $allowed_exts)) {
                            $photo_name = uniqid('student_') . '.' . $file_ext;
                            move_uploaded_file($_FILES['photo']['tmp_name'], $upload_dir . $photo_name);
                        }
                    }

                    $data = [
                        'username' => Security::sanitizeInput($_POST['username']),
                        'email' => Security::sanitizeInput($_POST['email']),
                        'password' => Security::sanitizeInput($_POST['password']),
                        'registration_number' => Security::sanitizeInput($_POST['registration_number']),
                        'first_name' => Security::sanitizeInput($_POST['first_name']),
                        'last_name' => Security::sanitizeInput($_POST['last_name']),
                        'gender' => Security::sanitizeInput($_POST['gender']),
                        'dob' => Security::sanitizeInput($_POST['dob']),
                        'phone' => Security::sanitizeInput($_POST['phone']),
                        'room_id' => Security::sanitizeInput($_POST['room_id']),
                        'photo' => $photo_name,
                        'address_proof' => Security::sanitizeInput($_POST['address_proof'] ?? ''),
                        'pan_card' => Security::sanitizeInput($_POST['pan_card'] ?? ''),
                        'employee_id' => Security::sanitizeInput($_POST['employee_id'] ?? '')
                    ];

                    // Very basic validation could go here
                    if ($studentModel->registerStudent($data)) {
                        $success = "Student registered successfully.";
                    } else {
                        $error = "Failed to register student. Username/Email/RegNo might already exist.";
                    }
                } elseif (isset($_POST['action']) && $_POST['action'] === 'edit') {
                    $student_id = (int)$_POST['student_id'];
                    $user_id = (int)$_POST['user_id'];
                    $status = Security::sanitizeInput($_POST['account_status']);
                    $room_id = empty($_POST['room_id']) ? null : $_POST['room_id'];
                    
                    // Update user status
                    $db = (new \App\Config\Database())->getConnection();
                    $stmt = $db->prepare("UPDATE users SET status = :status WHERE id = :user_id");
                    $stmt->execute([':status' => $status, ':user_id' => $user_id]);
                    
                    // Update room allocation
                    $stmt = $db->prepare("UPDATE students SET room_id = :room_id WHERE id = :student_id");
                    $stmt->execute([':room_id' => $room_id, ':student_id' => $student_id]);
                    
                    // Handle new photo upload (if provided)
                    if (isset($_FILES['new_photo']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/../../public/assets/uploads/';
                        $file_ext = strtolower(pathinfo($_FILES['new_photo']['name'], PATHINFO_EXTENSION));
                        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        if (in_array($file_ext, $allowed_exts)) {
                            $new_photo_name = 'student_' . $student_id . '_' . time() . '.' . $file_ext;
                            move_uploaded_file($_FILES['new_photo']['tmp_name'], $upload_dir . $new_photo_name);
                            $stmt = $db->prepare("UPDATE students SET photo = :photo WHERE id = :student_id");
                            $stmt->execute([':photo' => $new_photo_name, ':student_id' => $student_id]);
                        }
                    }
                    
                    $success = "Student details updated successfully.";
                } elseif (isset($_POST['action']) && $_POST['action'] === 'update_photo') {
                    // Quick photo-only update from camera modal
                    $student_id = (int)$_POST['student_id'];
                    if (isset($_FILES['new_photo']) && $_FILES['new_photo']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/../../public/assets/uploads/';
                        $file_ext = strtolower(pathinfo($_FILES['new_photo']['name'], PATHINFO_EXTENSION));
                        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        if (in_array($file_ext, $allowed_exts)) {
                            $new_photo_name = 'student_' . $student_id . '_' . time() . '.' . $file_ext;
                            move_uploaded_file($_FILES['new_photo']['tmp_name'], $upload_dir . $new_photo_name);
                            $db = (new \App\Config\Database())->getConnection();
                            $stmt = $db->prepare("UPDATE students SET photo = :photo WHERE id = :student_id");
                            $stmt->execute([':photo' => $new_photo_name, ':student_id' => $student_id]);
                            $success = "Photo updated successfully!";
                        } else {
                            $error = "Invalid file type. Only JPG, PNG, GIF, WEBP allowed.";
                        }
                    } else {
                        $error = "Please select a photo to upload.";
                    }
                    }
            }
        }

        if (isset($_GET['export']) && $_GET['export'] === 'csv') {
            $this->exportStudentsCsv($studentModel->getAllStudents());
            exit;
        }

        $students = $studentModel->getAllStudents();
        $rooms = $roomModel->getAllRooms(); // for dropdown in registration modal
        $csrf_token = Security::generateCsrfToken();

        require_once __DIR__ . '/../Views/admin/students.php';
    }

    private function exportStudentsCsv($students) {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="students_directory_' . date('Y-m-d') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Registration No.', 'First Name', 'Last Name', 'Email', 'Phone', 'PAN Card', 'Employee ID', 'Address Proof', 'Gender', 'DOB', 'Room Block', 'Room Number', 'Account Status']);
        
        foreach ($students as $student) {
            fputcsv($output, [
                $student['registration_number'],
                $student['first_name'],
                $student['last_name'],
                $student['email'],
                $student['phone'],
                $student['pan_card'] ?? 'N/A',
                $student['employee_id'] ?? 'N/A',
                $student['address_proof'] ?? 'N/A',
                $student['gender'],
                $student['dob'],
                $student['block'] ?? 'N/A',
                $student['room_number'] ?? 'N/A',
                $student['account_status']
            ]);
        }
        fclose($output);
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
        require_once __DIR__ . '/../Views/admin/leaves.php';
    }

    public function student_pdf() {
        $student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (!$student_id) {
            die("Invalid Request.");
        }
        
        $db = (new \App\Config\Database())->getConnection();
        $stmt = $db->prepare("SELECT s.*, u.email, u.status as account_status, r.block, r.room_number 
                              FROM students s 
                              LEFT JOIN users u ON s.user_id = u.id 
                              LEFT JOIN rooms r ON s.room_id = r.id 
                              WHERE s.id = :id");
        $stmt->execute([':id' => $student_id]);
        $student_info = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$student_info) {
            die("Student not found.");
        }
        
        require_once __DIR__ . '/../Views/admin/student_pdf.php';
    }

    public function idcards() {
        $currentPage = 'idcards';
        $studentModel = new \App\Models\Student();
        $students = $studentModel->getAllStudents();
        
        require_once __DIR__ . '/../Views/admin/idcards.php';
    }
}
?>
