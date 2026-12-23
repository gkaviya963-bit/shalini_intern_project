<?php
require_once __DIR__ . '/app/Config/Database.php';
$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // Find student ID for Shalini (or the logged-in user, which is likely student19 based on fix_students.php 'shalini')
    $stmt = $conn->prepare("SELECT id FROM students WHERE first_name = 'Shalini' OR user_id = (SELECT id FROM users WHERE username = 'shalini') LIMIT 1");
    $stmt->execute();
    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($student) {
        $student_id = $student['id'];
        
        // Delete existing fees to start fresh
        $stmt = $conn->prepare("DELETE FROM fees WHERE student_id = :sid");
        $stmt->execute([':sid' => $student_id]);

        // Insert a pending fee
        $stmt = $conn->prepare("INSERT INTO fees (student_id, amount_due, amount_paid, due_date, status) VALUES (:sid, 5000.00, 0, DATE_ADD(CURRENT_DATE, INTERVAL 5 DAY), 'pending')");
        $stmt->execute([':sid' => $student_id]);
        
        $conn->commit();
        echo "Successfully added pending fee for Shalini.\n";
    } else {
        echo "Could not find student Shalini.\n";
    }
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
