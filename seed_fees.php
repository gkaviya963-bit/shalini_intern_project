<?php
require_once __DIR__ . '/app/Config/Database.php';
require_once __DIR__ . '/app/Models/Fee.php';

$feeModel = new \App\Models\Fee();
$db = new \App\Config\Database();
$conn = $db->getConnection();

$conn->query("TRUNCATE TABLE fees");

// Get ALL distinct student IDs
$stmt = $conn->query("SELECT id FROM students GROUP BY id");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($students) > 0) {
    for ($i = 0; $i < count($students); $i++) {
        $student_id = $students[$i]['id'];
        $due_date = date('Y-m-d', strtotime('+' . rand(1, 30) . ' days'));
        
        // Randomly assign amounts
        $amount_due = array_rand(array_flip([1000, 3000, 5000, 7500, 10000]));
        $paid_options = [0, $amount_due, $amount_due / 2, $amount_due - 1000];
        $amount_paid = $paid_options[array_rand($paid_options)];
        
        if ($amount_paid < 0) $amount_paid = 0;

        $status = 'pending';
        if ($amount_paid >= $amount_due) {
            $status = 'paid';
        }
        // Even if partially paid, it should be 'pending'
        
        $feeModel->createFee($student_id, $amount_due, $amount_paid, $due_date, $status);
    }
    echo "Cleared old fees and inserted " . count($students) . " fresh fee records.";
} else {
    echo "No students found.";
}
?>
