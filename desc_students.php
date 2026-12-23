<?php
require_once __DIR__ . '/app/Config/Database.php';
$db = new \App\Config\Database();
$conn = $db->getConnection();
$stmt = $conn->query("DESCRIBE students");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
