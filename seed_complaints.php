<?php
require_once __DIR__ . '/app/Config/Database.php';
require_once __DIR__ . '/app/Models/Complaint.php';

$complaintModel = new \App\Models\Complaint();
$db = new \App\Config\Database();
$conn = $db->getConnection();

// Get some student IDs
$stmt = $conn->query("SELECT id FROM students LIMIT 4");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($students) > 0) {
    $categories = ['maintenance', 'cleaning', 'food', 'other'];
    $descriptions = [
        'Fan is not working properly, making weird noises.',
        'Bathroom needs cleaning, floor is slippery.',
        'Food quality was very poor today morning.',
        'Wi-Fi is not connecting since yesterday.'
    ];

    for ($i = 0; $i < 4; $i++) {
        $student_id = $students[$i % count($students)]['id'];
        $complaintModel->createComplaint($student_id, $categories[$i], $descriptions[$i]);
    }
    echo "Inserted 4 complaints.";
} else {
    echo "No students found to assign complaints to.";
}
?>
