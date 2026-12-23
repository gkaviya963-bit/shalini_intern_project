<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $sql = "ALTER TABLE leaves 
            ADD COLUMN total_days INT NULL AFTER return_date,
            ADD COLUMN destination VARCHAR(255) NULL AFTER reason,
            ADD COLUMN emergency_contact VARCHAR(20) NULL AFTER destination,
            ADD COLUMN document_path VARCHAR(255) NULL AFTER emergency_contact,
            ADD COLUMN warden_comments TEXT NULL AFTER status";
            
    $conn->exec($sql);
    echo "Columns added successfully!";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Columns already exist.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
