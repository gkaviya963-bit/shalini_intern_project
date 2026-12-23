<?php
require_once __DIR__ . '/app/Config/Database.php';
$db = new \App\Config\Database();
$conn = $db->getConnection();
$stmt = $conn->query("SELECT id, first_name, last_name, registration_number FROM students ORDER BY id");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($students);
echo "Found $total students.\n\n";
$updated = 0;
$errors = 0;
foreach ($students as $index => $student) {
    $student_id = $student['id'];
    if ($index % 3 === 0) {
        $woman_num = ($index % 90) + 1;
        $photo_url = "https://randomuser.me/api/portraits/women/{$woman_num}.jpg";
    } elseif ($index % 3 === 1) {
        $seed_name = urlencode($student['first_name'] . $student['last_name'] . $student_id);
        $photo_url = "https://i.pravatar.cc/150?u={$seed_name}";
    } else {
        $seed_name = urlencode($student['registration_number']);
        $photo_url = "https://avatar.iran.liara.run/public/girl?username={$seed_name}";
    }
    try {
        $update = $conn->prepare("UPDATE students SET photo = :photo WHERE id = :id");
        $update->execute([':photo' => $photo_url, ':id' => $student_id]);
        echo "OK: " . $student['first_name'] . " " . $student['last_name'] . " -> photo set\n";
        $updated++;
    } catch (Exception $e) {
        echo "ERR: " . $e->getMessage() . "\n";
        $errors++;
    }
}
echo "\nDone! Updated: $updated | Errors: $errors\n";
echo "Visit: http://localhost/shalini_internship/admin/students\n";
?>
