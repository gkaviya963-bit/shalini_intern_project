<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // 1. Unassign all students
    $conn->exec("UPDATE students SET room_id = NULL");
    
    // 2. Reset all room occupancies and status
    $conn->exec("UPDATE rooms SET occupancy = 0, status = 'available'");

    // 3. Fetch all students
    $stmt = $conn->query("SELECT id FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $blocks = ['A', 'B', 'C', 'D'];
    $block_index = 0;

    // 4. Distribute students evenly across blocks
    foreach ($students as $student) {
        $student_id = $student['id'];
        
        $block = $blocks[$block_index];
        
        // Find a room in the current block with available capacity
        $stmt = $conn->prepare("SELECT id, capacity, occupancy FROM rooms WHERE block = :block AND occupancy < capacity ORDER BY RAND() LIMIT 1");
        $stmt->execute([':block' => $block]);
        $room = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($room) {
            $room_id = $room['id'];
            
            // Assign student
            $updateStudent = $conn->prepare("UPDATE students SET room_id = :room_id WHERE id = :id");
            $updateStudent->execute([':room_id' => $room_id, ':id' => $student_id]);
            
            // Increment room occupancy
            $new_occupancy = $room['occupancy'] + 1;
            $new_status = ($new_occupancy >= $room['capacity']) ? 'full' : 'available';
            
            $updateRoom = $conn->prepare("UPDATE rooms SET occupancy = :occupancy, status = :status WHERE id = :id");
            $updateRoom->execute([':occupancy' => $new_occupancy, ':status' => $new_status, ':id' => $room_id]);
        }
        
        $block_index = ($block_index + 1) % 4; // Cycle through A, B, C, D
    }

    echo "Students successfully redistributed across all blocks!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
