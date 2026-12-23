<?php
require_once __DIR__ . '/app/Config/Database.php';
$db = new \App\Config\Database();
$conn = $db->getConnection();

try {
    $conn->beginTransaction();
    
    // Fix any fee where amount_paid is greater than amount_due
    $stmt = $conn->prepare("UPDATE fees SET amount_paid = amount_due WHERE amount_paid > amount_due");
    $stmt->execute();
    
    // Specifically check if Vaishu's fee is fixed
    // The previous script might have run it multiple times accumulating amount_paid
    $stmt = $conn->query("SELECT f.id, s.first_name, f.amount_due, f.amount_paid FROM fees f JOIN students s ON f.student_id = s.id WHERE s.first_name = 'Vaishu'");
    $vaishu_fees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $conn->commit();
    echo "Fixed fees where paid > due. Vaishu's current records:\n";
    print_r($vaishu_fees);
    
} catch (Exception $e) {
    $conn->rollBack();
    echo "Error: " . $e->getMessage();
}
?>
