<?php
require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = (new Database())->getConnection();

// Create attendance table
$sql = "CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent') DEFAULT 'Present',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_attendance (student_id, date),
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
)";
$db->exec($sql);
echo "Attendance table created.\n";

// Seed data from July 23 to July 25
$dates = ['2026-07-23', '2026-07-24', '2026-07-25'];
$studentsStmt = $db->query("SELECT id FROM students");
$students = $studentsStmt->fetchAll(PDO::FETCH_ASSOC);

$insertStmt = $db->prepare("INSERT IGNORE INTO attendance (student_id, date, status) VALUES (:student_id, :date, :status)");
$checkLeaveStmt = $db->prepare("SELECT id FROM leaves WHERE student_id = :student_id AND status = 'approved' AND :check_date >= leave_date AND :check_date <= return_date");

foreach ($dates as $date) {
    foreach ($students as $student) {
        $student_id = $student['id'];
        
        // Check if student is on leave on this date
        $checkLeaveStmt->execute([':student_id' => $student_id, ':check_date' => $date]);
        $onLeave = $checkLeaveStmt->fetch();
        
        $status = $onLeave ? 'Absent' : 'Present';
        
        $insertStmt->execute([
            ':student_id' => $student_id,
            ':date' => $date,
            ':status' => $status
        ]);
    }
}
echo "Attendance data seeded for 23rd to 25th.\n";
