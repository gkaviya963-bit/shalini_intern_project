<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    $stmt = $conn->query("DESCRIBE attendance");
    $schema = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    print_r($schema);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
