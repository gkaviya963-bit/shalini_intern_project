<?php
require 'app/Config/Database.php';
$db = (new \App\Config\Database())->getConnection();

// Get Shalini's ID
$stmt = $db->query("SELECT id FROM students WHERE first_name = 'Shalini'");
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if ($student) {
    // Insert a dummy complaint
    $stmt = $db->prepare("INSERT INTO complaints (student_id, category, description, status) VALUES (:student_id, 'Maintenance', 'Fan is making a loud noise in my room. Please fix it.', 'pending')");
    $stmt->execute([':student_id' => $student['id']]);
    echo "Dummy complaint added for Shalini.";
}
