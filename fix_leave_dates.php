<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Fix the 'Returned' leave date to be in the past so it makes sense logically
    $conn->exec("UPDATE leaves SET leave_date='2026-07-10', return_date='2026-07-12', total_days=3 WHERE status='returned'");
    
    echo "Leave dates fixed successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
