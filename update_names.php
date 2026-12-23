<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $new_names = [
        "Sugashini", "Shruthi", "Ishwarya", "Anushree", "Karthika", 
        "Nivetha", "Preethi", "Gopika", "Ashwini", "Brindha", "Harini"
    ];

    // Get the first 11 fake students (excluding 'Shalini' who might already be there)
    // We'll just look for students with first_name starting with 'FakeFirst'
    $stmt = $conn->query("SELECT id FROM students WHERE first_name LIKE 'FakeFirst%' ORDER BY id ASC LIMIT 11");
    $studentsToUpdate = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if(count($studentsToUpdate) === 0) {
        // Fallback: Just update any 11 students if there are no 'FakeFirst'
        $stmt = $conn->query("SELECT id FROM students WHERE first_name != 'Shalini' ORDER BY id ASC LIMIT 11");
        $studentsToUpdate = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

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

    echo "Successfully updated $count student names!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
