<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // 1. Change status enum
    $conn->exec("ALTER TABLE attendance MODIFY COLUMN status ENUM('Present', 'Absent', 'Late', 'On Leave') DEFAULT 'Present'");
    echo "Status modified.\n";

    // 2. Add check_in_time
    $conn->exec("ALTER TABLE attendance ADD COLUMN check_in_time TIME NULL AFTER date");
    echo "check_in_time added.\n";

    // 3. Add check_out_time
    $conn->exec("ALTER TABLE attendance ADD COLUMN check_out_time TIME NULL AFTER check_in_time");
    echo "check_out_time added.\n";

    // 4. Add remarks
    $conn->exec("ALTER TABLE attendance ADD COLUMN remarks TEXT NULL AFTER status");
    echo "remarks added.\n";

    echo "Database schema updated successfully.\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
