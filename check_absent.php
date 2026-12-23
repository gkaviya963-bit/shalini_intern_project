<?php
require 'app/Config/Database.php';
$db = (new \App\Config\Database())->getConnection();
$stmt = $db->query("SELECT s.first_name, s.last_name, r.block, r.room_number FROM attendance a JOIN students s ON a.student_id = s.id LEFT JOIN rooms r ON s.room_id = r.id WHERE a.date = '2026-07-25' AND a.status = 'Absent' AND s.first_name != 'Shalini'");
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
