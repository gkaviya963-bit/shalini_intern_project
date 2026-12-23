<?php
require 'app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

$blocks = ['B', 'C', 'D'];

foreach ($blocks as $block) {
    // 1. Create a room for this block
    $roomQuery = "INSERT INTO rooms (block, floor, room_number, capacity, occupancy, type, price_per_month, status) 
                  VALUES (:block, 1, :room_number, 4, 1, 'Standard Room (Non-AC)', 3000, 'available')";
    $stmt = $conn->prepare($roomQuery);
    $roomNumber = '10' . (rand(1, 9));
    $stmt->execute([
        ':block' => $block,
        ':room_number' => $roomNumber
    ]);
    
    $roomId = $conn->lastInsertId();

    // 2. Create User Account
    $username = 'dummy_student_' . strtolower($block) . rand(10, 99);
    $email = $username . '@example.com';
    $user_query = "INSERT INTO users (username, email, password_hash, role, status) VALUES (:username, :email, :password, 'student', 'active')";
    $user_stmt = $conn->prepare($user_query);
    $user_stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => password_hash('password123', PASSWORD_DEFAULT)
    ]);
    $userId = $conn->lastInsertId();

    // 3. Create a dummy student for this room
    $studentQuery = "INSERT INTO students (user_id, registration_number, first_name, last_name, phone, gender, dob, room_id, photo)
                     VALUES (:user_id, :reg, :fname, :lname, '9876543210', 'Male', '2000-01-01', :room_id, 'default_avatar.png')";
    
    $studentStmt = $conn->prepare($studentQuery);
    $reg = 'REG' . rand(1000, 9999);
    $fname = 'Student' . $block;
    $lname = 'Dummy';
    
    $studentStmt->execute([
        ':user_id' => $userId,
        ':reg' => $reg,
        ':fname' => $fname,
        ':lname' => $lname,
        ':room_id' => $roomId
    ]);
    
    $studentId = $conn->lastInsertId();

    // 4. Mark attendance for this dummy student today
    $attQuery = "INSERT INTO attendance (student_id, date, status) VALUES (:student_id, CURRENT_DATE, 'Present')";
    $attStmt = $conn->prepare($attQuery);
    $attStmt->execute([':student_id' => $studentId]);
}

echo "Successfully added dummy rooms and students for Blocks B, C, and D.";
?>
