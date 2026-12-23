<?php
require_once __DIR__ . '/app/Config/Database.php';
require_once __DIR__ . '/app/Models/Leave.php';

try {
    $leaveModel = new \App\Models\Leave();
    $result = $leaveModel->requestLeave(25, '2026-07-30', '2026-08-05', 'Testing insertion', 7, 'Home', '1234567890', null);
    
    if ($result) {
        echo "Insertion successful!\n";
    } else {
        echo "Insertion failed!\n";
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage() . "\n";
}
?>
