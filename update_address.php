<?php
require_once __DIR__ . '/app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

$towns = ['Chennai', 'Coimbatore', 'Madurai', 'Trichy', 'Salem', 'Tirunelveli', 'Erode', 'Vellore', 'Thoothukudi', 'Dindigul', 'Thanjavur', 'Ranipet', 'Sivakasi', 'Karur', 'Ooty'];

// Fetch all students
$stmt = $conn->query("SELECT id FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $student) {
    $id = $student['id'];
    
    // Pick one random town for origin
    $keys = array_rand($towns, 1);
    $from = $towns[$keys];
    $address = "No. " . rand(1, 150) . ", Main Road, " . $from;
    
    // Update student
    $updateStmt = $conn->prepare("UPDATE students SET address = :address WHERE id = :id");
    $updateStmt->execute([
        ':address' => $address,
        ':id' => $id
    ]);
}
echo "Updated all 20 students with 'From X to Y' address format.\n";
?>
