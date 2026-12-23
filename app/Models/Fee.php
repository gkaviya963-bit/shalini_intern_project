<?php
namespace App\Models;

use App\Config\Database;
use PDO;

class Fee {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function getFeesByStudentId($student_id) {
        $query = "SELECT * FROM fees WHERE student_id = :student_id ORDER BY due_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllFees() {
        $query = "
            SELECT f.*, s.first_name, s.last_name, s.registration_number 
            FROM fees f
            JOIN students s ON f.student_id = s.id
            ORDER BY s.first_name ASC, s.last_name ASC
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getFeeById($fee_id) {
        $query = "
            SELECT f.*, s.first_name, s.last_name, s.registration_number, u.email, s.phone 
            FROM fees f
            JOIN students s ON f.student_id = s.id
            JOIN users u ON s.user_id = u.id
            WHERE f.id = :id
        ";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $fee_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function createFee($student_id, $amount_due, $amount_paid, $due_date, $status) {
        $query = "INSERT INTO fees (student_id, amount_due, amount_paid, due_date, status) VALUES (:student_id, :amount_due, :amount_paid, :due_date, :status)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':amount_due', $amount_due);
        $stmt->bindParam(':amount_paid', $amount_paid);
        $stmt->bindParam(':due_date', $due_date);
        $stmt->bindParam(':status', $status);
        return $stmt->execute();
    }
    
    public function getTotalPending($student_id) {
        $query = "SELECT SUM(amount_due - amount_paid) as total_pending FROM fees WHERE student_id = :student_id AND status != 'paid'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total_pending'] ?? 0;
    }
    public function payFee($fee_id, $amount_paid) {
        // Fetch current fee details
        $query = "SELECT amount_due, amount_paid FROM fees WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $fee_id);
        $stmt->execute();
        $fee = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($fee) {
            $new_paid = $fee['amount_paid'] + $amount_paid;
            $status = ($new_paid >= $fee['amount_due']) ? 'paid' : 'pending';

            $update_query = "UPDATE fees SET amount_paid = :amount_paid, status = :status WHERE id = :id";
            $update_stmt = $this->conn->prepare($update_query);
            $update_stmt->bindParam(':amount_paid', $new_paid);
            $update_stmt->bindParam(':status', $status);
            $update_stmt->bindParam(':id', $fee_id);
            return $update_stmt->execute();
        }
        return false;
    }
}
?>
