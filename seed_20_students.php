<?php
require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = new Database();
$conn = $db->getConnection();

$target_students = 20;

// Get current count
$stmt = $conn->query("SELECT count(*) FROM students");
$current_count = $stmt->fetchColumn();

$to_insert = $target_students - $current_count;

if ($to_insert > 0) {
    for ($i = 0; $i < $to_insert; $i++) {
        $idx = $current_count + $i + 1;
        $username = "student" . $idx;
        $email = "student" . $idx . "@example.com";
        $password = password_hash("password123", PASSWORD_DEFAULT);
        
        $conn->beginTransaction();
        try {
            $user_query = "INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password, 'student')";
            $user_stmt = $conn->prepare($user_query);
            $user_stmt->execute([':username' => $username, ':email' => $email, ':password' => $password]);
            
            $user_id = $conn->lastInsertId();
            
            $first_name = "FakeFirst" . $idx;
            $last_name = "FakeLast" . $idx;
            $reg_no = "REG2026" . str_pad($idx, 3, "0", STR_PAD_LEFT);
            $phone = "9876543" . str_pad($idx, 3, "0", STR_PAD_LEFT);
            $address_proof = "aadhar_" . $idx . ".pdf";
            $pan_card = "ABCDE" . str_pad($idx, 4, "0", STR_PAD_LEFT) . "F";
            $employee_id = "EMP" . str_pad($idx, 4, "0", STR_PAD_LEFT);
            
            $student_query = "INSERT INTO students (user_id, registration_number, first_name, last_name, gender, dob, phone, address_proof, pan_card, employee_id) 
                              VALUES (:user_id, :reg_no, :first_name, :last_name, 'Male', '2005-01-01', :phone, :address_proof, :pan_card, :employee_id)";
            $student_stmt = $conn->prepare($student_query);
            $student_stmt->execute([
                ':user_id' => $user_id,
                ':reg_no' => $reg_no,
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':phone' => $phone,
                ':address_proof' => $address_proof,
                ':pan_card' => $pan_card,
                ':employee_id' => $employee_id
            ]);
            
            $conn->commit();
        } catch (Exception $e) {
            $conn->rollBack();
            echo "Error inserting student $idx: " . $e->getMessage() . "\n";
        }
    }
    echo "Successfully inserted $to_insert students.\n";
} else {
    echo "There are already $current_count students.\n";
}
?>
