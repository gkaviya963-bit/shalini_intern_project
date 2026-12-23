<?php
require_once __DIR__ . '/app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

$stmt = $conn->query("SELECT id, first_name, last_name, aadhaar_number, address_proof FROM students WHERE address_proof IS NOT NULL");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$uploads_dir = __DIR__ . '/public/assets/uploads/';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0777, true);
}

foreach ($students as $student) {
    $filename = $student['address_proof'];
    if (empty($filename)) continue;
    
    $filepath = $uploads_dir . $filename;
    
    $name = $student['first_name'] . ' ' . $student['last_name'];
    $aadhaar = $student['aadhaar_number'] ?? 'N/A';
    
    // A minimal valid PDF
    $pdfContent = "%PDF-1.4\n";
    $pdfContent .= "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n";
    $pdfContent .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
    $pdfContent .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n";
    
    $text = "Dummy Address Proof for " . $name . " (Aadhaar: " . $aadhaar . ")";
    $stream = "BT\n/F1 18 Tf\n50 700 Td\n(" . $text . ") Tj\nET";
    $streamLen = strlen($stream);
    
    $pdfContent .= "4 0 obj\n<< /Length " . $streamLen . " >>\nstream\n" . $stream . "\nendstream\nendobj\n";
    $pdfContent .= "5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n";
    $pdfContent .= "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000259 00000 n \n0000000374 00000 n \ntrailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n462\n%%EOF";
    
    file_put_contents($filepath, $pdfContent);
}

echo "Created " . count($students) . " dummy PDF files successfully.";
?>
