<?php
require_once __DIR__ . '/app/Config/Database.php';
$db = new \App\Config\Database();
$conn = $db->getConnection();

$conn->beginTransaction();
try {
    // 1. Ensure at least one room exists in each block A, B, C, D
    $blocks = ['A', 'B', 'C', 'D'];
    $room_ids = [];
    foreach ($blocks as $block) {
        $stmt = $conn->prepare("SELECT id FROM rooms WHERE block = :block LIMIT 1");
        $stmt->execute([':block' => $block]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$room) {
            $stmt = $conn->prepare("INSERT INTO rooms (block, floor, room_number, capacity, occupancy, type, price_per_month, status) VALUES (:block, 1, 101, 10, 0, 'Non-AC', 3000, 'available')");
            $stmt->execute([':block' => $block]);
            $room_ids[] = $conn->lastInsertId();
        } else {
            $room_ids[] = $room['id'];
        }
    }

    // 2. Fetch all 20 students
    $stmt = $conn->query("SELECT id FROM students ORDER BY id ASC LIMIT 20");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Reset all rooms occupancy to 0 first
    $conn->exec("UPDATE rooms SET occupancy = 0");

    // 4. Distribute students evenly across the 4 rooms (one per block)
    $room_counts = array_fill_keys($room_ids, 0);
    
    foreach ($students as $index => $student) {
        $room_id = $room_ids[$index % count($room_ids)];
        
        $stmt = $conn->prepare("UPDATE students SET room_id = :room_id WHERE id = :id");
        $stmt->execute([':room_id' => $room_id, ':id' => $student['id']]);
        
        $room_counts[$room_id]++;
    }

    // 5. Update room occupancy
    foreach ($room_counts as $r_id => $count) {
        $stmt = $conn->prepare("UPDATE rooms SET occupancy = :count WHERE id = :id");
        $stmt->execute([':count' => $count, ':id' => $r_id]);
    }

    // 6. Ensure some students have leaves so we see 'Absent' status
    // Delete all current leaves to start fresh
    $conn->exec("DELETE FROM leaves");
    
    // Assign leave to 4 students (1 from each block ideally, based on our distribution)
    for ($i = 0; $i < 4; $i++) {
        $student_id = $students[$i]['id']; // These will be assigned to different blocks due to modulo
        $stmt = $conn->prepare("INSERT INTO leaves (student_id, leave_date, return_date, reason, status) VALUES (:sid, CURRENT_DATE, DATE_ADD(CURRENT_DATE, INTERVAL 2 DAY), 'Going home', 'approved')");
        $stmt->execute([':sid' => $student_id]);
    }

    $conn->commit();
    echo "Successfully distributed students across A, B, C, and D blocks and assigned some leaves!";
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
