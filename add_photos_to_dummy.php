<?php
require_once __DIR__ . '/app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

$stmt = $conn->query("SELECT id, registration_number, photo FROM students LIMIT 5");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($students);
echo "</pre>";
?>
