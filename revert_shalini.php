<?php
require 'app/Config/Database.php';
$db = (new \App\Config\Database())->getConnection();
$db->exec("UPDATE attendance a JOIN students s ON a.student_id = s.id SET a.status = 'Present' WHERE s.first_name = 'Shalini' AND a.date = '2026-07-25'");
echo "Reverted Shalini to Present.";
