<?php
require 'app/Config/Database.php';
$db = (new \App\Config\Database())->getConnection();
$stmt = $db->query("SELECT s.first_name, a.date, a.status FROM attendance a JOIN students s ON a.student_id = s.id WHERE s.first_name = 'Shalini'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
