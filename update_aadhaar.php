<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $stmt = $conn->query("SELECT id FROM students WHERE aadhaar_number IS NULL OR aadhaar_number = ''");
    $studentsToUpdate = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $count = 0;
    foreach ($studentsToUpdate as $student) {
        // Generate a random 12-digit Aadhaar number
        $aadhaar = mt_rand(1000, 9999) . mt_rand(1000, 9999) . mt_rand(1000, 9999);
        
        $updateStmt = $conn->prepare("UPDATE students SET aadhaar_number = :aadhaar WHERE id = :id");
        $updateStmt->execute([
            ':aadhaar' => $aadhaar,
            ':id' => $student['id']
        ]);
        $count++;
    }

    echo "Successfully updated $count students with random Aadhaar numbers!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
