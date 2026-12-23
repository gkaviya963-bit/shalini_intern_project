<?php
// Ensure this is accessed via the controller
if (!isset($student_info)) {
    die("Direct access not permitted.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile PDF - <?= htmlspecialchars($student_info['registration_number']) ?></title>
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
            padding: 40px 20px;
        }
        .profile-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .profile-header {
            background: linear-gradient(135deg, #4f46e5, #0ea5e9);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }
        .photo-container {
            width: 150px;
            height: 150px;
            background: white;
            border: 5px solid white;
            border-radius: 50%;
            margin: -75px auto 20px auto;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            overflow: hidden;
            position: relative;
            z-index: 10;
        }
        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .detail-row {
            padding: 15px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .detail-value {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.1rem;
        }
        .qr-container {
            text-align: center;
            padding: 20px;
            background: #f8fafc;
            border-radius: 15px;
            border: 1px dashed #cbd5e1;
        }
        .qr-container img {
            border-radius: 10px;
        }
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.4);
            background: #4f46e5;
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
            .profile-card {
                box-shadow: none !important;
                border: 2px solid #e2e8f0 !important;
                margin-top: 50px;
            }
            .print-btn {
                display: none !important;
            }
            .profile-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body onload="setTimeout(() => window.print(), 500)">

    <div class="profile-card">
        <div class="profile-header">
            <h2 class="fw-bold mb-0">Smart Hostel Profiles</h2>
            <p class="mb-0" style="opacity: 0.8; font-weight: 300;">Official Student Record</p>
        </div>
        
        <?php 
            // Photo Logic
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
            } elseif (!empty($photo) && $photo !== 'default_avatar.png' && file_exists(__DIR__ . '/../../../public/assets/uploads/' . $photo)) {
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
        
        <div class="photo-container">
            <img src="<?= htmlspecialchars($photo_url) ?>" alt="Student Photo">
        </div>
        
        <div class="text-center mb-4">
            <h2 class="fw-bold text-dark"><?= htmlspecialchars($student_info['first_name'] . ' ' . $student_info['last_name']) ?></h2>
            <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
                <?= htmlspecialchars($student_info['registration_number']) ?>
            </span>
        </div>
        
        <div class="container pb-5 px-4">
            <div class="row g-4">
                <div class="col-md-8">
                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2"><i class="fa-solid fa-address-card me-2"></i> Personal Information</h5>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-calendar text-muted me-2"></i> Date of Birth</div>
                        <div class="col-sm-7 detail-value"><?= htmlspecialchars(date('d M Y', strtotime($student_info['dob'] ?? '2005-01-01'))) ?></div>
                    </div>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-droplet text-danger me-2"></i> Blood Group</div>
                        <div class="col-sm-7 detail-value">
                            <span class="badge bg-danger fs-6"><?= htmlspecialchars($student_info['blood_group'] ?? 'Unknown') ?></span>
                        </div>
                    </div>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-id-card text-muted me-2"></i> Aadhaar Number</div>
                        <div class="col-sm-7 detail-value"><?= htmlspecialchars($student_info['aadhaar_number'] ?? 'Not Provided') ?></div>
                    </div>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-phone text-muted me-2"></i> Contact Number</div>
                        <div class="col-sm-7 detail-value"><?= htmlspecialchars($student_info['phone'] ?? 'N/A') ?></div>
                    </div>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-envelope text-muted me-2"></i> Email Address</div>
                        <div class="col-sm-7 detail-value"><?= htmlspecialchars($student_info['email'] ?? 'N/A') ?></div>
                    </div>

                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-door-open text-muted me-2"></i> Room Allocated</div>
                        <div class="col-sm-7 detail-value">
                            <?php if ($student_info['room_number']): ?>
                                Block <?= htmlspecialchars($student_info['block'] . ' - ' . $student_info['room_number']) ?>
                            <?php else: ?>
                                <span class="text-warning">Unallocated</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row detail-row">
                        <div class="col-sm-5 detail-label"><i class="fa-solid fa-location-dot text-muted me-2"></i> Address</div>
                        <div class="col-sm-7 detail-value"><?= htmlspecialchars($student_info['address'] ?? 'N/A') ?></div>
                    </div>
                </div>
                
                <div class="col-md-4 d-flex flex-column align-items-center justify-content-center">
                    <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-qrcode me-2"></i> Scan QR Code</h5>
                    <div class="qr-container w-100">
                        <?php 
                            // Using standard QR code API
                            $qr_data = "Reg: " . $student_info['registration_number'] . "\nName: " . $student_info['first_name'] . ' ' . $student_info['last_name'] . "\nBlood: " . ($student_info['blood_group'] ?? 'O+') . "\nAadhaar: " . ($student_info['aadhaar_number'] ?? 'N/A');
                            $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=" . urlencode($qr_data);
                        ?>
                        <img src="<?= $qr_url ?>" alt="QR Code" class="img-fluid" style="width: 180px; height: 180px;">
                        <p class="mt-3 mb-0 text-muted small fw-bold">Official Digital Verify</p>
                    </div>
                    
                    <div class="mt-4 text-center w-100">
                        <hr class="mb-2">
                        <p class="text-muted small mb-0">Authorized Signature</p>
                        <h4 class="mt-2" style="font-family: 'Brush Script MT', cursive; color: #0f172a;">Smart Hostel Admin</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="print-btn d-print-none" onclick="window.print()">
        <i class="fa-solid fa-print me-2"></i> Save / Print PDF
    </button>

</body>
</html>
