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

    // 4. Distribute students into rooms without exceeding capacity
    foreach ($students as $student) {
        $student_id = $student['id'];
        
        // Find a room with available capacity
        $stmt = $conn->query("SELECT id, capacity, occupancy FROM rooms WHERE occupancy < capacity LIMIT 1");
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
    }

    echo "Students successfully reallocated and room occupancies/statuses synced!\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
