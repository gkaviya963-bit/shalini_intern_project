<?php
require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = new Database();
$conn = $db->getConnection();

$names = [
    "pavitha", "vaishu", "tamil", "kadharma", "mona", 
    "geethapriya", "lavanya", "moganapriya", "sandhiya", "sowmiya", 
    "deepa", "divya", "abi", "kavitha", "kanima", "thamarai", "kowsi",
    "kaviya", "shalini", "priya"
];

// Fetch all students ordered by id
$stmt = $conn->query("SELECT id, user_id FROM students ORDER BY id ASC LIMIT 20");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$rooms = [1, 2, 4]; // valid room IDs
$room_idx = 0;

function generatePAN() {
    $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $pan = '';
    for($i=0; $i<5; $i++) $pan .= $letters[rand(0, 25)];
    $pan .= rand(1000, 9999);
    $pan .= $letters[rand(0, 25)];
    return $pan;
}

$conn->beginTransaction();

try {
    foreach ($students as $index => $student) {
        $name = $names[$index] ?? "student" . $index;
        $first_name = ucfirst($name);
        $email = strtolower($name) . "@example.com";
        
        $reg_no = "REG" . date('Y') . str_pad($index + 1, 3, "0", STR_PAD_LEFT);
        $pan_card = generatePAN();
        
        $room_id = $rooms[$room_idx % count($rooms)];
        $room_idx++;

        // Update User
        $user_stmt = $conn->prepare("UPDATE users SET username = :username, email = :email, status = 'active' WHERE id = :user_id");
        $user_stmt->execute([':username' => $name, ':email' => $email, ':user_id' => $student['user_id']]);
        
        // Update Student
        $student_stmt = $conn->prepare("UPDATE students SET first_name = :first_name, last_name = '', registration_number = :reg_no, pan_card = :pan_card WHERE id = :id");
        $student_stmt->execute([
            ':first_name' => $first_name,
            ':reg_no' => $reg_no,
            ':pan_card' => $pan_card,
            ':id' => $student['id']
        ]);
    }
    
    $conn->commit();
    echo "Successfully updated students data.\n";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
?>
