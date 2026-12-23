<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Complaint {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getComplaintsByStudentId($student_id) {
        $query = "
            SELECT c.*, s.first_name, s.last_name, s.registration_number, r.room_number, r.block 
            FROM complaints c
            JOIN students s ON c.student_id = s.id
            LEFT JOIN rooms r ON s.room_id = r.id
            WHERE c.student_id = :student_id 
            ORDER BY c.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllComplaints() {
        $query = "
            SELECT c.*, s.first_name, s.last_name, s.registration_number, r.room_number, r.block 
            FROM complaints c
            JOIN students s ON c.student_id = s.id
            LEFT JOIN rooms r ON s.room_id = r.id
            ORDER BY c.created_at DESC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createComplaint($student_id, $category, $description) {
        $query = "INSERT INTO complaints (student_id, category, description) VALUES (:student_id, :category, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':description', $description);
        return $stmt->execute();
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE complaints SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
?>
