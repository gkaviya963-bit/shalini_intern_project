<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-id-card text-primary me-2"></i> My Digital ID Card</h2>
        <button class="btn btn-primary-glass" onclick="window.print()"><i class="fa-solid fa-print me-1"></i> Print / Save PDF</button>
    </div>

    <div class="row id-cards-container mt-4">
        <?php foreach ($students as $student_info): ?>
        <div class="col-md-6 col-lg-4 mb-5 print-card">
            <!-- ID Card Wrapper -->
            <div class="glass-panel p-0 overflow-hidden shadow-lg position-relative id-card mx-auto" style="border-radius: 20px; background: rgba(15, 23, 42, 0.8); max-width: 380px;">
                <!-- Header -->
                <div class="text-white text-center py-3" style="background: linear-gradient(135deg, #6366f1, #ec4899);">
                    <h4 class="fw-bold m-0" style="letter-spacing: 1px;"><i class="fa-solid fa-building-user me-2"></i> Smart Hostel</h4>
                    <small style="opacity: 0.9; letter-spacing: 2px; text-transform: uppercase; font-size: 0.75rem;">Student Identity Card</small>
                </div>
                
                <!-- Body -->
                <div class="p-4 text-center">
                    <div class="mb-3 position-relative d-inline-block">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg overflow-hidden" style="width: 100px; height: 100px; background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(236,72,153,0.2)); border: 3px solid #ec4899; padding: 4px;">
                            <div class="rounded-circle overflow-hidden w-100 h-100 bg-dark">
                                <?php 
                                    $gender = strtolower($student_info['gender'] ?? '');
                                    $gender_path = '';
                                    if (in_array($gender, ['male', 'm', 'boy'])) {
                                        $gender_path = 'boy';
                                    } elseif (in_array($gender, ['female', 'f', 'girl'])) {
                                        $gender_path = 'girl';
                                    }
                                    
                                    $photo = $student_info['photo'] ?? '';
                                    // Use local photo if it exists and is not default, otherwise use dynamic avatar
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
                                <img src="<?= htmlspecialchars($photo_url) ?>" alt="Student Photo" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="fw-bold mb-1" style="color: #fff; letter-spacing: 0.5px;"><?= htmlspecialchars($student_info['first_name'] . ' ' . $student_info['last_name']) ?></h4>
                    
                    <div class="d-inline-block px-3 py-1 rounded-pill mb-3 mt-1 shadow-sm" style="background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.3); color: #818cf8; font-weight: 600; font-size: 0.8rem;">
                        <i class="fa-solid fa-id-badge me-1"></i> <?= htmlspecialchars($student_info['registration_number']) ?>
                    </div>
                    
                    <div class="row text-start px-2 mt-2">
                        <div class="col-6 mb-3">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-door-open me-1 text-primary"></i> Room No</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 1rem;"><?= htmlspecialchars(($student_info['block'] ?? 'N/A') . '-' . ($student_info['room_number'] ?? 'N/A')) ?></span>
                        </div>
                        <div class="col-6 mb-3">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-calendar me-1 text-primary"></i> DOB</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 1rem;"><?= htmlspecialchars(date('d M Y', strtotime($student_info['dob'] ?? date('Y-m-d')))) ?></span>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-phone me-1 text-primary"></i> Phone</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 1rem;"><?= htmlspecialchars($student_info['phone'] ?? '') ?></span>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-droplet me-1 text-danger"></i> Blood Group</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 1rem;"><?= htmlspecialchars($student_info['blood_group'] ?? 'O+') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Footer / QR Code -->
                <div class="text-center py-2 border-top" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.1) !important;">
                    <?php
                        $qr_data = "Name: " . trim($student_info['first_name'] . ' ' . $student_info['last_name']) . "\n" .
                                   "Reg No: " . $student_info['registration_number'] . "\n" .
                                   "Room: " . ($student_info['block'] ?? 'N/A') . "-" . ($student_info['room_number'] ?? 'N/A') . "\n" .
                                   "DOB: " . date('d M Y', strtotime($student_info['dob'] ?? date('Y-m-d'))) . "\n" .
                                   "Phone: " . ($student_info['phone'] ?? '') . "\n" .
                                   "Blood Group: " . ($student_info['blood_group'] ?? 'O+');
                    ?>
                    <div class="d-inline-block bg-white rounded p-1 mt-1 qr-code-container" data-qrdata="<?= htmlspecialchars($qr_data, ENT_QUOTES, 'UTF-8') ?>"></div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .id-cards-container, .id-cards-container * {
            visibility: visible;
        }
        .id-cards-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .print-card {
            page-break-inside: avoid;
            margin-bottom: 20px !important;
        }
        .id-card {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            box-shadow: none !important;
            border: 1px solid #ccc !important;
        }
        #sidebar, .navbar { display: none !important; }
        body { background: white !important; }
    }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var qrContainers = document.querySelectorAll(".qr-code-container");
        qrContainers.forEach(function(container) {
            var data = container.getAttribute("data-qrdata");
            new QRCode(container, {
                text: data,
                width: 70,
                height: 70,
                colorDark : "#000000",
                colorLight : "#ffffff",
                correctLevel : QRCode.CorrectLevel.M
            });
            // Ensure the generated img/canvas is centered
            var children = container.children;
            for (var i = 0; i < children.length; i++) {
                children[i].style.margin = "0 auto";
                children[i].style.display = "block";
            }
        });
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
