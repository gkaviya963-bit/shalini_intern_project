<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-user-graduate text-primary me-2"></i> Student Portal</h2>
        <span class="text-muted">Welcome, <?= htmlspecialchars($student_info['name']) ?></span>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-2">
        <!-- ID Card Section -->
        <div class="col-md-5 col-lg-4">
            <?php $my_info = $this->student_info; ?>
            <div class="glass-panel p-0 overflow-hidden shadow-lg position-relative id-card mx-auto h-100" style="border-radius: 20px; background: rgba(15, 23, 42, 0.8);">
                <!-- Header -->
                <div class="text-white text-center py-3" style="background: linear-gradient(135deg, #6366f1, #ec4899);">
                    <h5 class="fw-bold m-0" style="letter-spacing: 1px;"><i class="fa-solid fa-building-user me-2"></i> Smart Hostel</h5>
                    <small style="opacity: 0.9; letter-spacing: 2px; text-transform: uppercase; font-size: 0.65rem;">Student Identity Card</small>
                </div>
                
                <!-- Body -->
                <div class="p-3 text-center">
                    <div class="mb-3 position-relative d-inline-block">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center shadow-lg overflow-hidden" style="width: 100px; height: 100px; background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(236,72,153,0.2)); border: 3px solid #ec4899; padding: 4px;">
                            <div class="rounded-circle overflow-hidden w-100 h-100 bg-dark">
                                <?php 
                                    $gender = strtolower($my_info['gender'] ?? '');
                                    $gender_path = '';
                                    if (in_array($gender, ['male', 'm', 'boy'])) {
                                        $gender_path = 'boy';
                                    } elseif (in_array($gender, ['female', 'f', 'girl'])) {
                                        $gender_path = 'girl';
                                    }
                                    
                                    $photo = $my_info['photo'] ?? '';
                                    if (filter_var($photo, FILTER_VALIDATE_URL)) {
                                        $photo_url = $photo;
                                    } elseif (!empty($photo) && $photo !== 'default_avatar.png' && file_exists(__DIR__ . '/../../../public/assets/uploads/' . $photo)) {
                                        $photo_url = '/shalini_internship/public/assets/uploads/' . htmlspecialchars($photo);
                                    } else {
                                        $seed = urlencode($my_info['registration_number'] ?? $my_info['first_name']);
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
                    
                    <h4 class="fw-bold mb-1" style="color: #fff; letter-spacing: 0.5px;"><?= htmlspecialchars($my_info['first_name'] . ' ' . $my_info['last_name']) ?></h4>
                    
                    <div class="d-inline-block px-3 py-1 rounded-pill mb-3 mt-1 shadow-sm" style="background: rgba(99, 102, 241, 0.15); border: 1px solid rgba(99, 102, 241, 0.3); color: #818cf8; font-weight: 600; font-size: 0.8rem;">
                        <i class="fa-solid fa-id-badge me-1"></i> <?= htmlspecialchars($my_info['registration_number']) ?>
                    </div>
                    
                    <div class="row text-start px-2 mt-1">
                        <div class="col-6 mb-3">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-door-open me-1 text-primary"></i> Room No</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 0.9rem;"><?= htmlspecialchars(($my_info['block'] ?? 'N/A') . '-' . ($my_info['room_number'] ?? 'N/A')) ?></span>
                        </div>
                        <div class="col-6 mb-3">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-calendar me-1 text-primary"></i> DOB</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 0.9rem;"><?= htmlspecialchars(date('d M Y', strtotime($my_info['dob'] ?? '2005-01-01'))) ?></span>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-phone me-1 text-primary"></i> Phone</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 0.9rem;"><?= htmlspecialchars($my_info['phone'] ?? 'N/A') ?></span>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="d-block text-uppercase" style="color: #a1a1aa; font-size: 0.65rem; letter-spacing: 1px; font-weight: 600;"><i class="fa-solid fa-droplet me-1 text-danger"></i> Blood Group</small>
                            <span class="fw-bold" style="color: #f8fafc; font-size: 0.9rem;"><?= htmlspecialchars($my_info['blood_group'] ?? 'O+') ?></span>
                        </div>
                    </div>
                </div>

                <!-- Footer / QR Code -->
                <div class="text-center py-2 border-top" style="background: rgba(255,255,255,0.02); border-color: rgba(255,255,255,0.1) !important;">
                    <?php
                        $qr_data = "Name: " . trim($my_info['first_name'] . ' ' . $my_info['last_name']) . "\n" .
                                   "Reg No: " . $my_info['registration_number'] . "\n" .
                                   "Room: " . ($my_info['block'] ?? 'N/A') . "-" . ($my_info['room_number'] ?? 'N/A') . "\n" .
                                   "DOB: " . date('d M Y', strtotime($my_info['dob'] ?? date('Y-m-d'))) . "\n" .
                                   "Phone: " . ($my_info['phone'] ?? '') . "\n" .
                                   "Blood Group: " . ($my_info['blood_group'] ?? 'O+');
                    ?>
                    <div class="d-inline-block bg-white rounded p-1 mt-1 qr-code-container" data-qrdata="<?= htmlspecialchars($qr_data, ENT_QUOTES, 'UTF-8') ?>"></div>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="col-md-7 col-lg-8">
            <div class="row g-4 row-cols-1 row-cols-md-2 h-100">
                <div class="col">
                    <div class="glass-panel p-4 h-100 text-center border-start border-primary border-4 hover-scale">
                        <div class="icon-box">
                            <i class="fa-solid fa-door-closed fa-2x text-primary"></i>
                        </div>
                        <h6 class="text-muted mb-2 mt-2">My Room</h6>
                        <h3 class="fw-bold text-primary m-0"><?= htmlspecialchars($student_info['room']) ?></h3>
                    </div>
                </div>
                <div class="col">
                    <div class="glass-panel p-4 h-100 text-center border-start border-success border-4 hover-scale">
                        <div class="icon-box">
                            <i class="fa-solid fa-clipboard-user fa-2x text-success"></i>
                        </div>
                        <h6 class="text-muted mb-2 mt-2">Status</h6>
                        <h3 class="fw-bold text-success m-0"><?= htmlspecialchars($student_info['status']) ?></h3>
                    </div>
                </div>
                <div class="col">
                    <div class="glass-panel p-4 h-100 text-center border-start border-danger border-4 hover-scale">
                        <div class="icon-box">
                            <i class="fa-solid fa-file-invoice-dollar fa-2x text-danger"></i>
                        </div>
                        <h6 class="text-muted mb-2 mt-2">Pending Dues</h6>
                        <h3 class="fw-bold text-danger m-0">₹ <?= htmlspecialchars(number_format($student_info['pending_dues'])) ?></h3>
                    </div>
                </div>
                <div class="col">
                    <div class="glass-panel p-4 h-100 text-center border-start border-info border-4 hover-scale">
                        <div class="icon-box">
                            <i class="fa-solid fa-money-bill-trend-up fa-2x text-info"></i>
                        </div>
                        <h6 class="text-muted mb-2 mt-2">Total Paid</h6>
                        <h3 class="fw-bold text-info m-0">₹ <?= htmlspecialchars(number_format($student_info['total_paid'])) ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fees Management Section -->
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="glass-panel p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="fa-solid fa-money-bill-wave text-success me-2"></i> My Fee Details</h5>
                    <div class="text-end">
                        <span class="fw-bold"><?= htmlspecialchars($student_info['name']) ?></span><br>
                        <small class="text-muted">Room: <?= htmlspecialchars($student_info['room']) ?></small>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Due Date</th>
                                <th>Amount Due</th>
                                <th>Amount Paid</th>
                                <th class="text-danger">Balance</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($fees)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No fee records found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($fees as $fee): ?>
                                    <tr>
                                        <td><?= date('d M Y', strtotime($fee['due_date'])) ?></td>
                                        <td>₹<?= number_format($fee['amount_due']) ?></td>
                                        <td><span class="text-success">₹<?= number_format($fee['amount_paid']) ?></span></td>
                                        <td><span class="text-danger fw-bold">₹<?= number_format($fee['amount_due'] - $fee['amount_paid']) ?></span></td>
                                        <td>
                                            <?php 
                                                $badgeClass = 'bg-warning text-dark';
                                                if ($fee['status'] === 'paid') $badgeClass = 'bg-success';
                                                elseif ($fee['status'] === 'partial') $badgeClass = 'bg-info';
                                                elseif (strtotime($fee['due_date']) < time() && $fee['status'] !== 'paid') $badgeClass = 'bg-danger';
                                            ?>
                                            <span class="badge <?= $badgeClass ?>" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#breakdownModal<?= $fee['id'] ?>" title="View Breakdown"><?= htmlspecialchars(ucfirst($fee['status'])) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($fee['status'] !== 'paid'): ?>
                                            <form method="POST" action="/shalini_internship/student/dashboard" class="d-flex align-items-center gap-2">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                                <input type="hidden" name="action" value="pay_fee">
                                                <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                                                <div class="input-group input-group-sm" style="width: 220px;">
                                                    <span class="input-group-text">₹</span>
                                                    <input type="number" name="amount" class="form-control" placeholder="Pay Amount" max="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" value="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" required>
                                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Simulate paying this amount online?')">Pay Now</button>
                                                </div>
                                            </form>
                                            <?php else: ?>
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="text-muted"><i class="fa-solid fa-check-circle text-success"></i> Fully Paid</span>
                                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#receiptModal<?= $fee['id'] ?>"><i class="fa-solid fa-receipt"></i> Receipt</button>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    
    <!-- My Attendance Log -->
    <div class="row g-4 mt-1">
        <div class="col-12">
            <div class="glass-panel p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <h5 class="fw-bold m-0"><i class="fa-solid fa-calendar-days text-primary me-2"></i> My Attendance Log</h5>
                    <div class="d-flex gap-2">
                        <select id="attendanceMonthFilter" class="form-select form-select-sm" style="width: auto;">
                            <option value="all">All Months</option>
                            <!-- Month options will be populated by JS -->
                        </select>
                        <button id="downloadAttendanceBtn" class="btn btn-sm btn-outline-primary fw-bold">
                            <i class="fa-solid fa-download me-1"></i> Download
                        </button>
                    </div>
                </div>

                <?php
                $my_total_days = count($student_info['attendance_history']);
                $my_present = 0;
                $my_absent = 0;
                foreach($student_info['attendance_history'] as $record) {
                    if($record['status'] === 'Present') $my_present++;
                    else $my_absent++;
                }
                $my_percentage = $my_total_days > 0 ? round(($my_present / $my_total_days) * 100) : 0;
                ?>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="glass-panel p-3 text-center h-100 border-start border-secondary border-4 hover-scale" style="background: rgba(255,255,255,0.4);">
                            <div class="icon-box mx-auto mb-2" style="width:40px;height:40px;">
                                <i class="fa-solid fa-calendar-days text-secondary"></i>
                            </div>
                            <h6 class="text-muted mb-1 small">Total Days</h6>
                            <h4 class="fw-bold text-dark m-0"><?= $my_total_days ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-panel p-3 text-center h-100 border-start border-success border-4 hover-scale" style="background: rgba(255,255,255,0.4);">
                            <div class="icon-box mx-auto mb-2" style="width:40px;height:40px;">
                                <i class="fa-solid fa-check text-success"></i>
                            </div>
                            <h6 class="text-muted mb-1 small">Present</h6>
                            <h4 class="fw-bold text-success m-0"><?= $my_present ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-panel p-3 text-center h-100 border-start border-danger border-4 hover-scale" style="background: rgba(255,255,255,0.4);">
                            <div class="icon-box mx-auto mb-2" style="width:40px;height:40px;">
                                <i class="fa-solid fa-xmark text-danger"></i>
                            </div>
                            <h6 class="text-muted mb-1 small">Absent</h6>
                            <h4 class="fw-bold text-danger m-0"><?= $my_absent ?></h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="glass-panel p-3 text-center h-100 border-start border-primary border-4 hover-scale" style="background: rgba(255,255,255,0.4);">
                            <div class="icon-box mx-auto mb-2" style="width:40px;height:40px;">
                                <i class="fa-solid fa-percent text-primary"></i>
                            </div>
                            <h6 class="text-muted mb-1 small">Attendance %</h6>
                            <h4 class="fw-bold text-primary m-0"><?= $my_percentage ?>%</h4>
                        </div>
                    </div>
                </div>
                
                <style>
                .calendar-grid {
                    display: grid;
                    grid-template-columns: repeat(7, 1fr);
                    gap: 8px;
                    text-align: center;
                }
                .calendar-day-header {
                    padding: 10px 0;
                    font-size: 0.9rem;
                }
                .calendar-day {
                    aspect-ratio: 1;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    border-radius: 8px;
                    border: 1px solid rgba(0,0,0,0.05);
                    background: rgba(255,255,255,0.5);
                    font-weight: 500;
                    font-size: 1.1rem;
                    position: relative;
                }
                .calendar-day.present {
                    background: rgba(25, 135, 84, 0.1);
                    color: #198754;
                    border: 1px solid rgba(25, 135, 84, 0.2);
                }
                .calendar-day.absent {
                    background: rgba(220, 53, 69, 0.1);
                    color: #dc3545;
                    border: 1px solid rgba(220, 53, 69, 0.2);
                }
                .calendar-day.empty {
                    background: transparent;
                    border: none;
                }
                .calendar-day .status-dot {
                    width: 6px;
                    height: 6px;
                    border-radius: 50%;
                    margin-top: 4px;
                }
                .calendar-day.present .status-dot { background: #198754; }
                .calendar-day.absent .status-dot { background: #dc3545; }
                </style>

                <div class="calendar-container mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <button id="prevMonth" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-chevron-left"></i></button>
                        <h5 id="calendarMonthYear" class="fw-bold mb-0 text-dark"></h5>
                        <button id="nextMonth" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-chevron-right"></i></button>
                    </div>
                    <div class="calendar-grid">
                        <div class="calendar-day-header text-muted fw-bold">Sun</div>
                        <div class="calendar-day-header text-muted fw-bold">Mon</div>
                        <div class="calendar-day-header text-muted fw-bold">Tue</div>
                        <div class="calendar-day-header text-muted fw-bold">Wed</div>
                        <div class="calendar-day-header text-muted fw-bold">Thu</div>
                        <div class="calendar-day-header text-muted fw-bold">Fri</div>
                        <div class="calendar-day-header text-muted fw-bold">Sat</div>
                    </div>
                </div>
                <p class="text-muted small mt-2 m-0"><i class="fa-solid fa-circle-info me-1"></i> Attendance starts from July 23, 2026. Approved leaves automatically reflect as Absent.</p>
            </div>
        </div>
    </div>
    
    
    <!-- Modals for Breakdown and Receipt -->
    <?php if(!empty($fees)): foreach ($fees as $fee): ?>
        <!-- Breakdown Modal -->
        <div class="modal fade" id="breakdownModal<?= $fee['id'] ?>" tabindex="-1" aria-labelledby="breakdownModalLabel<?= $fee['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-panel">
                    <div class="modal-header border-bottom border-glass">
                        <h5 class="modal-title text-dark" id="breakdownModalLabel<?= $fee['id'] ?>">Fee Breakdown</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <?php
                                    $base_rent = 0; $mess = 0; $maint = 0; $category = 'Standard Room';
                                    if ($fee['amount_due'] <= 1000) {
                                        $category = 'Short Term / Guest Room';
                                        $base_rent = $fee['amount_due'] * 0.5; $mess = $fee['amount_due'] * 0.3; $maint = $fee['amount_due'] * 0.2;
                                    } elseif ($fee['amount_due'] <= 3000) {
                                        $category = 'Shared Room (Non-AC)';
                                        $base_rent = $fee['amount_due'] * 0.5; $mess = $fee['amount_due'] * 0.4; $maint = $fee['amount_due'] * 0.1;
                                    } elseif ($fee['amount_due'] <= 5000) {
                                        $category = 'Standard Room (Non-AC)';
                                        $base_rent = 2500; $mess = 2000; $maint = 500;
                                    } elseif ($fee['amount_due'] <= 7500) {
                                        $category = 'Premium Room (Attached Bath)';
                                        $base_rent = 4000; $mess = 2500; $maint = 1000;
                                    } else {
                                        $category = 'AC Room (Single)';
                                        $base_rent = 5000; $mess = 3000; $maint = 2000;
                                    }
                                ?>
                                <tr>
                                    <td colspan="2" class="text-center pb-3 border-bottom border-glass">
                                        <span class="badge bg-primary px-3 py-2"><?= $category ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pt-3">Room Rent</td>
                                    <td class="text-end pt-3">₹ <?= number_format($base_rent, 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Food / Mess</td>
                                    <td class="text-end">₹ <?= number_format($mess, 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Maintenance & Amenities</td>
                                    <td class="text-end">₹ <?= number_format($maint, 2) ?></td>
                                </tr>
                                <tr class="border-top border-glass">
                                    <th class="pt-3">Total Amount</th>
                                    <th class="text-end pt-3 text-primary">₹ <?= number_format($fee['amount_due'], 2) ?></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt Modal -->
        <div class="modal fade" id="receiptModal<?= $fee['id'] ?>" tabindex="-1" aria-labelledby="receiptModalLabel<?= $fee['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-panel">
                    <div class="modal-header border-bottom border-glass">
                        <h5 class="modal-title text-dark" id="receiptModalLabel<?= $fee['id'] ?>"><i class="fa-solid fa-file-invoice text-success me-2"></i> Payment Receipt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4 text-dark">
                        <div class="mb-3">
                            <i class="fa-solid fa-circle-check text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Payment Successful</h4>
                        <p class="text-muted mb-4">Transaction completed for Fee ID: #<?= $fee['id'] ?></p>
                        
                        <div class="p-3 rounded text-start mb-3 border" style="background: rgba(0,0,0,0.03);">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Date Paid:</span>
                                <span><?= date('d/m/Y', strtotime($fee['due_date'])) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Amount Paid:</span>
                                <span class="fw-bold text-success">₹ <?= number_format($fee['amount_paid'], 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Status:</span>
                                <span class="badge bg-success">Paid</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fa-solid fa-print me-2"></i> Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const attendanceData = <?php 
        $formatted_attendance = [];
        foreach($student_info['attendance_history'] as $record) {
            $formatted_attendance[$record['date']] = $record['status']; 
        }
        echo json_encode($formatted_attendance);
    ?>;

    let currentDate = new Date();

    // --- Populate Month Filter Dropdown ---
    const monthFilter = document.getElementById('attendanceMonthFilter');
    const monthNames = ["January", "February", "March", "April", "May", "June",
                        "July", "August", "September", "October", "November", "December"];

    // Collect unique year-month combos from attendance data
    const uniqueMonths = {};
    Object.keys(attendanceData).forEach(dateStr => {
        const d = new Date(dateStr);
        const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
        uniqueMonths[key] = { year: d.getFullYear(), month: d.getMonth() };
    });

    // Sort months ascending
    const sortedMonths = Object.keys(uniqueMonths).sort();
    sortedMonths.forEach(key => {
        const { year, month } = uniqueMonths[key];
        const option = document.createElement('option');
        option.value = key;
        option.textContent = monthNames[month] + ' ' + year;
        monthFilter.appendChild(option);
    });

    // Set dropdown to current month by default if it exists
    const nowKey = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;
    if (uniqueMonths[nowKey]) {
        monthFilter.value = nowKey;
    } else if (sortedMonths.length > 0) {
        // Default to the last (most recent) available month
        const lastKey = sortedMonths[sortedMonths.length - 1];
        currentDate = new Date(uniqueMonths[lastKey].year, uniqueMonths[lastKey].month, 1);
        monthFilter.value = lastKey;
    }

    function renderCalendar(date) {
        const year = date.getFullYear();
        const month = date.getMonth();
        
        document.getElementById('calendarMonthYear').textContent = monthNames[month] + " " + year;
        
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        
        const grid = document.querySelector('.calendar-grid');
        const headers = Array.from(grid.querySelectorAll('.calendar-day-header'));
        grid.innerHTML = '';
        headers.forEach(h => grid.appendChild(h));
        
        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement('div');
            emptyCell.className = 'calendar-day empty';
            grid.appendChild(emptyCell);
        }
        
        for (let day = 1; day <= daysInMonth; day++) {
            const dayCell = document.createElement('div');
            dayCell.className = 'calendar-day text-dark';
            
            const dateString = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
            
            let html = `<span>${day}</span>`;
            
            if (attendanceData[dateString]) {
                const status = attendanceData[dateString];
                if (status === 'Present') {
                    dayCell.className += ' present';
                    dayCell.title = 'Present';
                } else {
                    dayCell.className += ' absent';
                    dayCell.title = 'Absent / Leave';
                }
                html += `<div class="status-dot"></div>`;
            }
            
            dayCell.innerHTML = html;
            grid.appendChild(dayCell);
        }

        // Sync dropdown with current calendar month
        const key = `${year}-${String(month + 1).padStart(2, '0')}`;
        if (monthFilter.querySelector(`option[value="${key}"]`)) {
            monthFilter.value = key;
        } else {
            monthFilter.value = 'all';
        }
    }
    
    renderCalendar(currentDate);
    
    // Month filter dropdown → jump calendar to selected month
    monthFilter.addEventListener('change', function() {
        if (this.value === 'all') return;
        const [y, m] = this.value.split('-').map(Number);
        currentDate = new Date(y, m - 1, 1);
        renderCalendar(currentDate);
    });

    document.getElementById('prevMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar(currentDate);
    });
    
    document.getElementById('nextMonth').addEventListener('click', () => {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar(currentDate);
    });

    document.getElementById('downloadAttendanceBtn').addEventListener('click', function() {
        let csvContent = "data:text/csv;charset=utf-8,Date,Status\n";
        
        let entries = Object.entries(attendanceData).sort((a, b) => (a[0] > b[0] ? -1 : 1));
        
        if (entries.length === 0) {
            alert("No attendance data available to download.");
            return;
        }

        entries.forEach(function(rowArray) {
            let row = rowArray[0] + "," + rowArray[1];
            csvContent += row + "\r\n";
        });
        
        var encodedUri = encodeURI(csvContent);
        var link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "my_attendance_report.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
});
</script>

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
