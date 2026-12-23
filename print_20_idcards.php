<?php
require_once __DIR__ . '/app/Config/Database.php';

$db = new \App\Config\Database();
$conn = $db->getConnection();

// Fetch 20 students
$stmt = $conn->prepare("SELECT s.*, u.email, u.status as account_status, r.block, r.room_number 
                        FROM students s 
                        LEFT JOIN users u ON s.user_id = u.id 
                        LEFT JOIN rooms r ON s.room_id = r.id 
                        ORDER BY s.id ASC LIMIT 20");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print 20 Digital ID Cards</title>
    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            padding: 20px;
        }
        .id-card {
            border-radius: 20px; 
            background: #0f172a; 
            color: white;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2);
            position: relative;
            overflow: hidden;
            max-width: 380px;
            margin: 0 auto;
        }
        .id-card-header {
            background: linear-gradient(135deg, #6366f1, #ec4899);
            text-align: center;
            padding: 15px;
        }
        .photo-container {
            width: 100px; 
            height: 100px; 
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(236,72,153,0.2)); 
            border: 3px solid #ec4899; 
            padding: 4px;
            border-radius: 50%;
            margin: 0 auto 15px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        }
        .photo-inner {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            overflow: hidden;
            background: #1e293b;
        }
        .badge-reg {
            background: rgba(99, 102, 241, 0.15); 
            border: 1px solid rgba(99, 102, 241, 0.3); 
            color: #818cf8; 
            font-weight: 600; 
            font-size: 0.8rem;
            padding: 5px 15px;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 20px;
        }
        .info-label {
            color: #a1a1aa; 
            font-size: 0.65rem; 
            letter-spacing: 1px; 
            font-weight: 600;
            text-transform: uppercase;
            display: block;
        }
        .info-value {
            color: #f8fafc; 
            font-size: 1rem;
            font-weight: 700;
        }
        .id-card-footer {
            background: rgba(255,255,255,0.02); 
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
            padding: 10px;
        }
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            padding: 15px 25px;
            border-radius: 50px;
            font-size: 1.1rem;
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
            background: #6366f1;
            color: white;
            border: none;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .print-btn:hover {
            transform: scale(1.05);
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .print-btn {
                display: none !important;
            }
            .print-card {
                page-break-inside: avoid;
                margin-bottom: 30px !important;
            }
            .id-card {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                border: 1px solid #ccc !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="container py-4">
        <div class="text-center mb-5 d-print-none">
            <h1 class="fw-bold">Digital ID Cards (20 Members)</h1>
            <p class="text-muted">Click the button in the bottom right to save as PDF or Print.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($students as $student_info): ?>
            <div class="col-md-6 col-lg-4 print-card">
                <div class="id-card">
                    <div class="id-card-header">
                        <h4 class="fw-bold m-0" style="letter-spacing: 1px;"><i class="fa-solid fa-building-user me-2"></i> Smart Hostel</h4>
                        <small style="opacity: 0.9; letter-spacing: 2px; text-transform: uppercase; font-size: 0.75rem;">Student Identity Card</small>
                    </div>
                    
                    <div class="p-4 text-center">
                        <div class="photo-container">
                            <div class="photo-inner">
                                <?php 
                                    $gender = strtolower($student_info['gender'] ?? '');
                                    $gender_path = '';
                                    if (in_array($gender, ['male', 'm', 'boy'])) {
                                        $gender_path = 'boy';
                                    } elseif (in_array($gender, ['female', 'f', 'girl'])) {
                                        $gender_path = 'girl';
                                    }
                                    
                                    $photo = $student_info['photo'] ?? '';
                                    if (filter_var($photo, FILTER_VALIDATE_URL)) {
                                        $photo_url = $photo;
                                    } elseif (!empty($photo) && $photo !== 'default_avatar.png' && file_exists(__DIR__ . '/public/assets/uploads/' . $photo)) {
                                        $photo_url = '/shalini_internship/public/assets/uploads/' . htmlspecialchars($photo);
                                    } else {
                                        $seed = urlencode($student_info['registration_number'] ?? $student_info['first_name']);
                                        if ($gender_path) {
                                            $photo_url = "https://avatar.iran.liara.run/public/{$gender_path}?username={$seed}";
                                        } else {
                                            $photo_url = "https://avatar.iran.liara.run/public?username={$seed}";
                                        }
                                    }
                                ?>
                                <img src="<?= htmlspecialchars($photo_url) ?>" alt="Student Photo" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                        
                        <h4 class="fw-bold mb-1"><?= htmlspecialchars($student_info['first_name'] . ' ' . $student_info['last_name']) ?></h4>
                        
                        <div class="badge-reg">
                            <i class="fa-solid fa-id-badge me-1"></i> <?= htmlspecialchars($student_info['registration_number']) ?>
                        </div>
                        
                        <div class="row text-start px-2 mt-2">
                            <div class="col-6 mb-3">
                                <span class="info-label"><i class="fa-solid fa-door-open me-1 text-primary"></i> Room No</span>
                                <span class="info-value"><?= htmlspecialchars(($student_info['block'] ?? 'N/A') . '-' . ($student_info['room_number'] ?? 'N/A')) ?></span>
                            </div>
                            <div class="col-6 mb-3">
                                <span class="info-label"><i class="fa-solid fa-calendar me-1 text-primary"></i> DOB</span>
                                <span class="info-value"><?= htmlspecialchars(date('d M Y', strtotime($student_info['dob'] ?? '2005-01-01'))) ?></span>
                            </div>
                            <div class="col-6 mb-2">
                                <span class="info-label"><i class="fa-solid fa-phone me-1 text-primary"></i> Phone</span>
                                <span class="info-value"><?= htmlspecialchars($student_info['phone'] ?? 'N/A') ?></span>
                            </div>
                            <div class="col-6 mb-2">
                                <span class="info-label"><i class="fa-solid fa-droplet me-1 text-danger"></i> Blood</span>
                                <span class="info-value"><?= htmlspecialchars($student_info['blood_group'] ?? 'O+') ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="id-card-footer">
                        <i class="fa-solid fa-barcode fa-2x" style="color: rgba(255,255,255,0.5);"></i>
                        <div class="mt-1" style="font-family: monospace; color: rgba(255,255,255,0.4); letter-spacing: 3px; font-size: 0.7rem;">
                            <?= htmlspecialchars($student_info['registration_number']) ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <button class="print-btn d-print-none" onclick="window.print()">
        <i class="fa-solid fa-print me-2"></i> Print All 20 ID Cards
    </button>

</body>
</html>
