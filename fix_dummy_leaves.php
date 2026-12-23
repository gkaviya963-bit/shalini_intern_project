<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Find 4 other students
    $stmt = $conn->query("SELECT id FROM students WHERE first_name != 'Shalini' LIMIT 4");
    $other_students = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (count($other_students) < 4) {
        die("Not enough other students found in the database.");
    }

    // Get the 4 leave records
    $stmt = $conn->query("SELECT id, leave_date, return_date FROM leaves ORDER BY id ASC LIMIT 4");
    $leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $destinations = ['Chennai', 'Coimbatore', 'Madurai', 'Trichy'];

    foreach ($leaves as $index => $leave) {
        $student_id = $other_students[$index];
        $dest = $destinations[$index];
        
        $start = new DateTime($leave['leave_date']);
        $end = new DateTime($leave['return_date']);
        $diff = $start->diff($end);
        $total_days = $diff->days + 1;

        $updateStmt = $conn->prepare("UPDATE leaves SET student_id = :sid, destination = :dest, total_days = :days WHERE id = :id");
        $updateStmt->execute([
            ':sid' => $student_id,
            ':dest' => $dest,
            ':days' => $total_days,
            ':id' => $leave['id']
        ]);
    }

    echo "Leaves reassigned to other students, total_days and destination updated successfully!";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
