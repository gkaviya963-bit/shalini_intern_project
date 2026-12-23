<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Fetch all student IDs
    $stmt = $conn->query("SELECT id FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    $updateStmt = $conn->prepare("UPDATE students SET dob = :dob, blood_group = :blood_group WHERE id = :id");

    $count = 0;
    foreach ($students as $student) {
        // Random date between 2000-01-01 and 2005-12-31
        $start = strtotime("2000-01-01");
        $end = strtotime("2006-12-31");
        $randomTimestamp = mt_rand($start, $end);
        $randomDob = date("Y-m-d", $randomTimestamp);

        // Random blood group
        $randomBg = $bloodGroups[array_rand($bloodGroups)];

        $updateStmt->execute([
            ':dob' => $randomDob,
            ':blood_group' => $randomBg,
            ':id' => $student['id']
        ]);
        $count++;
    }

    echo "Successfully updated DOB and Blood Group for $count students.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
