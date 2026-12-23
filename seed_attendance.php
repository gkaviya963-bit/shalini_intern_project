<?php
require 'app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // Clear existing attendance first so we don't get duplicate key errors
    $conn->query("DELETE FROM attendance");

    // Fetch the 20 students
    $stmt = $conn->query("SELECT id FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Dates from 23rd to 29th (Today)
    $dates = [
        '2026-07-23',
        '2026-07-24',
        '2026-07-25',
        '2026-07-26',
        '2026-07-27',
        '2026-07-28',
        '2026-07-29' // Today
    ];

    $insertStmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (:student_id, :date, :status)");

    foreach ($dates as $date) {
        foreach ($students as $student) {
            // Give a 15% chance of being absent for realistic data
            $is_absent = (rand(1, 100) <= 15);
            $status = $is_absent ? 'Absent' : 'Present';
            
            $insertStmt->execute([
                ':student_id' => $student['id'],
                ':date' => $date,
                ':status' => $status
            ]);
        }
    }

    $conn->commit();
    echo "Successfully seeded attendance data from July 23 to July 29 for all 50 members.";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
