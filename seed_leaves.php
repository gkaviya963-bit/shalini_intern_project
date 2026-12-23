<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Get 4 random students
    $stmt = $conn->query("SELECT id, first_name, last_name FROM students LIMIT 4");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($students) === 0) {
        die("No students found in the database.\n");
    }

    $reasons = [
        "Going home for a family function.",
        "Medical appointment and checkup.",
        "Attending sister's wedding.",
        "Not feeling well, need rest.",
        "Out of town for a competition."
    ];

    $statuses = ['approved', 'pending', 'rejected', 'returned'];

    $conn->query("TRUNCATE TABLE leaves");

    foreach ($students as $index => $student) {
        $student_id = $student['id'];
        $leave_date = date('Y-m-d', strtotime('+' . ($index + 1) . ' days'));
        $return_date = date('Y-m-d', strtotime('+' . ($index + 3) . ' days'));
        $reason = $reasons[$index % count($reasons)];
        $status = $statuses[$index % count($statuses)];
        
        $insert_stmt = $conn->prepare("INSERT INTO leaves (student_id, leave_date, return_date, reason, status) VALUES (:student_id, :leave_date, :return_date, :reason, :status)");
        $insert_stmt->execute([
            ':student_id' => $student_id,
            ':leave_date' => $leave_date,
            ':return_date' => $return_date,
            ':reason' => $reason,
            ':status' => $status
        ]);

        echo "Created leave for {$student['first_name']} {$student['last_name']} - Status: $status\n";
    }

    echo "Successfully seeded leaves for 4 students!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
