<?php
require 'app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // Find 3 available rooms in Block C
    $stmtC = $conn->query("SELECT id FROM rooms WHERE block = 'C' AND status = 'available' LIMIT 3");
    $roomsC = $stmtC->fetchAll(PDO::FETCH_ASSOC);

    // Find 2 available rooms in Block D
    $stmtD = $conn->query("SELECT id FROM rooms WHERE block = 'D' AND status = 'available' LIMIT 2");
    $roomsD = $stmtD->fetchAll(PDO::FETCH_ASSOC);

    if (count($roomsC) < 3 || count($roomsD) < 2) {
        throw new Exception("Not enough available rooms in Block C or D.");
    }

    $newStudents = [
        ['first_name' => 'Vikram', 'last_name' => 'Rathore', 'email' => 'vikram@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'phone' => '9988776655', 'room_id' => $roomsC[0]['id']],
        ['first_name' => 'Sanjay', 'last_name' => 'Kumar', 'email' => 'sanjay@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'phone' => '9988776656', 'room_id' => $roomsC[1]['id']],
        ['first_name' => 'Karthik', 'last_name' => 'Rajan', 'email' => 'karthik@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'phone' => '9988776657', 'room_id' => $roomsC[2]['id']],
        
        ['first_name' => 'Arvind', 'last_name' => 'Swamy', 'email' => 'arvind@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'phone' => '9988776658', 'room_id' => $roomsD[0]['id']],
        ['first_name' => 'Prabhu', 'last_name' => 'Deva', 'email' => 'prabhu@example.com', 'password' => password_hash('password123', PASSWORD_DEFAULT), 'phone' => '9988776659', 'room_id' => $roomsD[1]['id']]
    ];

    $insertUserStmt = $conn->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password, 'student')");
    $insertStudentStmt = $conn->prepare("INSERT INTO students (user_id, registration_number, first_name, last_name, gender, dob, phone, room_id, address) VALUES (:user_id, :registration_number, :first_name, :last_name, 'Male', '2005-01-01', :phone, :room_id, 'Chennai, TN')");
    $updateRoomStmt = $conn->prepare("UPDATE rooms SET occupancy = occupancy + 1, status = IF(occupancy + 1 >= capacity, 'occupied', 'available') WHERE id = :room_id");

    $regCounter = 900;
    foreach ($newStudents as $student) {
        $insertUserStmt->execute([
            ':username' => explode('@', $student['email'])[0],
            ':email' => $student['email'],
            ':password' => $student['password']
        ]);
        $user_id = $conn->lastInsertId();

        $insertStudentStmt->execute([
            ':user_id' => $user_id,
            ':registration_number' => 'REG' . $regCounter++,
            ':first_name' => $student['first_name'],
            ':last_name' => $student['last_name'],
            ':phone' => $student['phone'],
            ':room_id' => $student['room_id']
        ]);

        $updateRoomStmt->execute([':room_id' => $student['room_id']]);
    }

    $conn->commit();
    echo "Successfully added 3 students to Block C and 2 students to Block D!";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
