<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Leave {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getLeavesByStudentId($student_id) {
        $query = "SELECT * FROM leaves WHERE student_id = :student_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllLeaves() {
        $query = "
            SELECT l.*, s.first_name, s.last_name, s.registration_number, r.room_number, r.block 
            FROM leaves l
            JOIN students s ON l.student_id = s.id
            LEFT JOIN rooms r ON s.room_id = r.id
            ORDER BY l.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function requestLeave($student_id, $leave_date, $return_date, $reason, $total_days, $destination, $emergency_contact, $document_path) {
        $query = "INSERT INTO leaves (student_id, leave_date, return_date, total_days, reason, destination, emergency_contact, document_path) 
                  VALUES (:student_id, :leave_date, :return_date, :total_days, :reason, :destination, :emergency_contact, :document_path)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':leave_date', $leave_date);
        $stmt->bindParam(':return_date', $return_date);
        $stmt->bindParam(':total_days', $total_days);
        $stmt->bindParam(':reason', $reason);
        $stmt->bindParam(':destination', $destination);
        $stmt->bindParam(':emergency_contact', $emergency_contact);
        $stmt->bindParam(':document_path', $document_path);
        return $stmt->execute();
    }

    public function updateStatus($id, $status, $comments = null) {
        $query = "UPDATE leaves SET status = :status, warden_comments = :comments WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':comments', $comments);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
