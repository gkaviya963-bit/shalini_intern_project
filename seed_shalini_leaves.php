<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Get Shalini's student ID
    $stmt = $conn->query("SELECT id FROM students WHERE first_name LIKE '%Shalini%' LIMIT 1");
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$student) {
        die("Shalini not found in the database.\n");
    }
    
    $student_id = $student['id'];

    $reasons = [
        "Going home for a family function.",
        "Medical appointment and checkup.",
        "Attending sister's wedding.",
        "Not feeling well, need rest."
    ];

    $statuses = ['approved', 'pending', 'rejected', 'returned'];

    // Optional: delete existing leaves for Shalini to avoid duplicates
    $conn->query("DELETE FROM leaves WHERE student_id = $student_id");

    for ($index = 0; $index < 4; $index++) {
        $leave_date = date('Y-m-d', strtotime('+' . ($index + 1) . ' days'));
        $return_date = date('Y-m-d', strtotime('+' . ($index + 3) . ' days'));
        $reason = $reasons[$index];
        $status = $statuses[$index];
        
        $insert_stmt = $conn->prepare("INSERT INTO leaves (student_id, leave_date, return_date, reason, status) VALUES (:student_id, :leave_date, :return_date, :reason, :status)");
        $insert_stmt->execute([
            ':student_id' => $student_id,
            ':leave_date' => $leave_date,
            ':return_date' => $return_date,
            ':reason' => $reason,
            ':status' => $status
        ]);
        echo "Created leave for Shalini - Status: $status\n";
    }

    echo "Successfully seeded 4 leaves for Shalini!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
