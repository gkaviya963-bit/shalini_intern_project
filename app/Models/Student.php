<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Student {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getAllStudents() {
        $query = "
            SELECT s.*, u.email, u.status as account_status, r.room_number, r.block 
            FROM students s
            JOIN users u ON s.user_id = u.id
            LEFT JOIN rooms r ON s.room_id = r.id
            ORDER BY s.first_name ASC, s.last_name ASC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentByUserId($user_id) {
        $query = "
            SELECT s.*, r.room_number, r.block 
            FROM students s
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE s.user_id = :user_id LIMIT 1
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registerStudent($data) {
        try {
            $this->conn->beginTransaction();

            // 1. Create User Account
            $user_query = "INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password, 'student')";
            $user_stmt = $this->conn->prepare($user_query);
            $user_stmt->bindParam(':username', $data['username']);
            $user_stmt->bindParam(':email', $data['email']);
            
            // Default password logic could be here, or passed in
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            $user_stmt->bindParam(':password', $hashed_password);
            $user_stmt->execute();

            $user_id = $this->conn->lastInsertId();

            // 2. Create Student Profile
            $query_student = "INSERT INTO students (user_id, registration_number, first_name, last_name, gender, dob, phone, room_id, photo, address_proof, pan_card, employee_id) 
                              VALUES (:user_id, :reg_no, :first_name, :last_name, :gender, :dob, :phone, :room_id, :photo, :address_proof, :pan_card, :employee_id)";
            $stmt_student = $this->conn->prepare($query_student);
            $stmt_student->bindParam(':user_id', $user_id);
            $stmt_student->bindParam(':reg_no', $data['registration_number']);
            $stmt_student->bindParam(':first_name', $data['first_name']);
            $stmt_student->bindParam(':last_name', $data['last_name']);
            $stmt_student->bindParam(':gender', $data['gender']);
            $stmt_student->bindParam(':dob', $data['dob']);
            $stmt_student->bindParam(':phone', $data['phone']);
            $stmt_student->bindParam(':photo', $data['photo']);
            
            $room_id = empty($data['room_id']) ? null : $data['room_id'];
            $stmt_student->bindParam(':room_id', $room_id);
            
            $address_proof = $data['address_proof'] ?? null;
            $pan_card = $data['pan_card'] ?? null;
            $employee_id = $data['employee_id'] ?? null;
            $stmt_student->bindParam(':address_proof', $address_proof);
            $stmt_student->bindParam(':pan_card', $pan_card);
            $stmt_student->bindParam(':employee_id', $employee_id);
            
            $stmt_student->execute();

            // 3. Update Room Occupancy if room assigned
            if (!empty($data['room_id'])) {
                $room_query = "UPDATE rooms SET occupancy = occupancy + 1 WHERE id = :room_id";
                $room_stmt = $this->conn->prepare($room_query);
                $room_stmt->bindParam(':room_id', $data['room_id']);
                $room_stmt->execute();
            }

            $this->conn->commit();
            return true;

        } catch (\PDOException $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>
