<?php
require_once __DIR__ . '/app/Config/Database.php';

use App\Config\Database;

$db = new Database();
$conn = $db->getConnection();

try {
    $stmt = $conn->query("SELECT id, registration_number FROM students ORDER BY registration_number ASC");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $conn->beginTransaction();

    $counter = 1;
    foreach ($students as $student) {
        $emp_id = "EMP" . str_pad($counter, 4, "0", STR_PAD_LEFT);
        $update_stmt = $conn->prepare("UPDATE students SET employee_id = :emp_id WHERE id = :id");
        $update_stmt->execute([
            ':emp_id' => $emp_id,
            ':id' => $student['id']
        ]);
        $counter++;
    }

    $conn->commit();
    echo "Employee IDs updated sequentially.\n";
} catch (Exception $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    echo "Error: " . $e->getMessage() . "\n";
}
?>
