<?php
require 'app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();

    // 1. Delete all rooms that are currently empty (occupancy = 0 or status = 'available') 
    //    BUT wait, we should only delete rooms that have NO students assigned.
    $stmt = $conn->query("
        DELETE FROM rooms 
        WHERE id NOT IN (SELECT DISTINCT room_id FROM students WHERE room_id IS NOT NULL)
    ");

    // 2. We want to insert empty rooms to reach these exact "Available" targets:
    $targets = [
        'A' => 15,
        'B' => 5,
        'C' => 20,
        'D' => 30
    ];

    $insertStmt = $conn->prepare("INSERT INTO rooms (block, floor, room_number, capacity, occupancy, type, price_per_month, status) VALUES (:block, :floor, :room_number, 4, 0, 'Standard Room', 3500, 'available')");

    foreach ($targets as $block => $count) {
        for ($i = 1; $i <= $count; $i++) {
            // Floor 1-3 randomly
            $floor = rand(1, 3);
            $roomNumber = $floor . sprintf('%02d', $i + 50); // e.g., 151, 252 to avoid clashes with existing occupied rooms
            
            $insertStmt->execute([
                ':block' => $block,
                ':floor' => $floor,
                ':room_number' => $roomNumber
            ]);
        }
    }

    $conn->commit();
    echo "Successfully seeded exactly 70 available rooms (A:15, B:5, C:20, D:30) to match the dashboard expectations!";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
