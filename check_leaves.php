<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $stmt = $conn->query("SELECT * FROM leaves ORDER BY created_at DESC LIMIT 5");
    $leaves = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    print_r($leaves);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
