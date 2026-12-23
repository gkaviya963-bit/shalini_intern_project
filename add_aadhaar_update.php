<?php
require_once __DIR__ . '/app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

// Add aadhaar_number column if it doesn't exist
try {
    $conn->exec("ALTER TABLE students ADD COLUMN aadhaar_number VARCHAR(12) AFTER phone");
    echo "Added aadhaar_number column.\n";
} catch (PDOException $e) {
    echo "aadhaar_number column already exists.\n";
}

// Fetch all students
$stmt = $conn->query("SELECT id, first_name FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($students as $student) {
    $id = $student['id'];
    $name = urlencode($student['first_name']);
    
    // Generate a 12 digit random Aadhaar number
    $aadhaar = rand(1000, 9999) . rand(1000, 9999) . rand(1000, 9999);
    
    // Unique photo using randomuser female portraits
    $photo = "https://randomuser.me/api/portraits/women/" . ($id % 90 + 1) . ".jpg";
    
    // Address proof dummy file name
    $address_proof = "aadhar_proof_stu" . $id . ".pdf";
    
    // Update student
    $updateStmt = $conn->prepare("UPDATE students SET aadhaar_number = :aadhaar, photo = :photo, address_proof = :address_proof WHERE id = :id");
    $updateStmt->execute([
        ':aadhaar' => $aadhaar,
        ':photo' => $photo,
        ':address_proof' => $address_proof,
        ':id' => $id
    ]);
}
echo "Updated all 20 students with unique photos, aadhaar numbers, and address proofs.\n";
?>
