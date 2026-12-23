<?php
require 'app/Config/Database.php';
$db = (new \App\Config\Database())->getConnection();
$stmt = $db->query("SELECT id FROM students WHERE first_name = 'Shalini'");
$student = $stmt->fetch(PDO::FETCH_ASSOC);
if ($student) {
    $db->exec("UPDATE attendance SET status = 'Absent' WHERE student_id = " . $student['id'] . " AND date = '2026-07-25'");
    echo "Shalini is now marked Absent for today.";
}
