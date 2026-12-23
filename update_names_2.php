<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $new_names = [
        "Malavika", "Faridha", "Roshini", "Nirosha", "Manju", 
        "Jayasri", "Janani", "Ranjini", "Hemalatha", "Latha", 
        "Hemavathi", "Simran", "Thrisha", "Nisha", "Moni", 
        "Shivangi", "Nayanthra", "Samantha", "Saipallavi", "Devi", 
        "Yamini", "Akila", "Vasuki", "Rasika", "Gomathi", "Sri"
    ];

    // Find the students who still have "FakeFirst" as their first name
    $stmt = $conn->query("SELECT id FROM students WHERE first_name LIKE 'FakeFirst%' ORDER BY id ASC LIMIT 26");
    $studentsToUpdate = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $count = 0;
    foreach ($studentsToUpdate as $index => $student) {
        if(isset($new_names[$index])) {
            $updateStmt = $conn->prepare("UPDATE students SET first_name = :first_name, last_name = '' WHERE id = :id");
            $updateStmt->execute([
                ':first_name' => $new_names[$index],
                ':id' => $student['id']
            ]);
            $count++;
        }
    }

    echo "Successfully updated $count more student names!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
