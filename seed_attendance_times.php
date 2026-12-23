<?php
require_once __DIR__ . '/app/Config/Database.php';

try {
    $db = new \App\Config\Database();
    $conn = $db->getConnection();

    // Get all students
    $stmt = $conn->query("SELECT id FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $dates = [date('Y-m-d', strtotime('-1 day')), date('Y-m-d')]; // Yesterday and Today

    $count = 0;
    foreach ($dates as $date) {
        foreach ($students as $student) {
            $student_id = $student['id'];
            
            // Randomly decide present or absent (85% present)
            $is_present = rand(1, 100) <= 85;
            
            if ($is_present) {
                // Occasional Late status
                $is_late = rand(1, 100) <= 15;
                $status = $is_late ? 'Late' : 'Present';
                
                if ($is_late) {
                    $check_in = sprintf("10:%02d:00", rand(0, 45)); // Late check-in
                    $remarks = "Arrived late";
                } else {
                    $hour = rand(8, 9);
                    $minute = rand(0, 59);
                    $check_in = sprintf("%02d:%02d:00", $hour, $minute);
                    $remarks = rand(0, 4) == 0 ? "On time" : "";
                }
                
                // Random check-out between 16:30 and 18:30
                $hour_out = rand(16, 18);
                $minute_out = rand(0, 59);
                $check_out = sprintf("%02d:%02d:00", $hour_out, $minute_out);
                
            } else {
                $status = 'Absent';
                $check_in = null;
                $check_out = null;
                $remarks = rand(0, 2) == 0 ? "Uninformed absence" : "Medical leave";
            }

            // Insert or Update
            $sql = "INSERT INTO attendance (student_id, date, check_in_time, check_out_time, status, remarks) 
                    VALUES (:student_id, :date, :check_in, :check_out, :status, :remarks)
                    ON DUPLICATE KEY UPDATE 
                        check_in_time = :check_in2, 
                        check_out_time = :check_out2, 
                        status = :status2, 
                        remarks = :remarks2";
            
            $stmtInsert = $conn->prepare($sql);
            $stmtInsert->execute([
                ':student_id' => $student_id,
                ':date' => $date,
                ':check_in' => $check_in,
                ':check_out' => $check_out,
                ':status' => $status,
                ':remarks' => $remarks,
                ':check_in2' => $check_in,
                ':check_out2' => $check_out,
                ':status2' => $status,
                ':remarks2' => $remarks
            ]);
            $count++;
        }
    }

    echo "Successfully seeded $count attendance records with check-in/out times!\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
