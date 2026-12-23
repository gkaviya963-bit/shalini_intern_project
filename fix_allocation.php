<?php
require 'app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // 1. Find and delete the 3 dummy students we just added (StudentB, StudentC, StudentD)
    $stmt = $conn->query("SELECT id, user_id FROM students WHERE first_name IN ('StudentB', 'StudentC', 'StudentD')");
    $dummy_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($dummy_students as $student) {
        $conn->query("DELETE FROM attendance WHERE student_id = " . $student['id']);
        $conn->query("DELETE FROM fees WHERE student_id = " . $student['id']);
        $conn->query("DELETE FROM students WHERE id = " . $student['id']);
        $conn->query("DELETE FROM users WHERE id = " . $student['user_id']);
    }

    // 2. Fetch the existing original 20 students
    $stmt = $conn->query("SELECT id FROM students ORDER BY id ASC LIMIT 20");
    $original_students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Ensure we have rooms in blocks B, C, D to allocate them to.
    $blocks = ['A', 'B', 'C', 'D'];
    $room_ids = [];
    foreach ($blocks as $block) {
        $stmt = $conn->prepare("SELECT id FROM rooms WHERE block = :block LIMIT 1");
        $stmt->execute([':block' => $block]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($room) {
            $room_ids[] = $room['id'];
        } else {
            // Create a room if it doesn't exist for this block
            $stmt = $conn->prepare("INSERT INTO rooms (block, floor, room_number, capacity, occupancy, type, price_per_month, status) VALUES (:block, 1, :room_number, 10, 0, 'Standard', 3000, 'available')");
            $stmt->execute([':block' => $block, ':room_number' => '101']);
            $room_ids[] = $conn->lastInsertId();
        }
    }

    // 4. Distribute the 20 students equally across the 4 rooms (5 students each)
    $i = 0;
    foreach ($original_students as $student) {
        $room_idx = floor($i / 5); // 0, 1, 2, 3
        if ($room_idx > 3) $room_idx = 3;
        
        $assigned_room_id = $room_ids[$room_idx];
        
        $stmt = $conn->prepare("UPDATE students SET room_id = :room_id WHERE id = :student_id");
        $stmt->execute([':room_id' => $assigned_room_id, ':student_id' => $student['id']]);
        
        $i++;
    }

    $conn->commit();
    echo "Successfully reverted to exactly 20 students and reallocated them across blocks A, B, C, and D.";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
