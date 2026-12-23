<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-calendar-check text-primary me-2"></i> My Attendance History</h2>
    </div>
    
    <?php if (isset($error) && $error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (isset($success) && $success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row g-4 mt-1">
        <!-- Today's Attendance Table for All Members -->
        <div class="col-12">
            <div class="glass-panel p-4">
                <?php 
                    $total_present = 0; $total_absent = 0;
                    foreach($blocks_data as $b) { 
                        $total_present += $b['present']; 
                        $total_absent += $b['absent']; 
                    }
                    $total_members = $total_present + $total_absent;
                ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0"><i class="fa-solid fa-users text-primary me-2"></i> Today's Attendance (All <?= $total_members ?> Members)</h5>
                    <div>
                        <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-2 me-2">Present: <?= $total_present ?></span>
                        <span class="badge bg-danger bg-opacity-75 rounded-pill px-3 py-2">Absent: <?= $total_absent ?></span>
                    </div>
                </div>
                
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle table-sm">
                        <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Room</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($all_members)): ?>
                                <?php $i = 1; foreach($all_members as $member): ?>
                                    <tr>
                                        <td class="text-muted"><?= $i++ ?></td>
                                        <td class="fw-bold"><?= htmlspecialchars($member['first_name'] . ' ' . $member['last_name']) ?></td>
                                        <td><?= htmlspecialchars($member['block'] . '-' . $member['room_number']) ?></td>
                                        <td>
                                            <?php if($member['attendance_status'] === 'Present'): ?>
                                                <span class="badge bg-success bg-opacity-75 rounded-pill px-3 py-1"><i class="fa-solid fa-check me-1"></i> Present</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-75 rounded-pill px-3 py-1"><i class="fa-solid fa-xmark me-1"></i> Absent</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No members found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- My Attendance History -->
        <div class="col-12 mt-4">
            <div class="glass-panel p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0"><i class="fa-solid fa-calendar-days text-info me-2"></i> My Personal Log (From July 23, 2026)</h5>
                    <?php if ($today_status_explicit === null): ?>
                        <form method="POST" class="m-0">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                            <input type="hidden" name="action" value="mark_present">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm"><i class="fa-solid fa-hand-sparkles me-2"></i> Mark Present for Today</button>
                        </form>
                    <?php else: ?>
                        <span class="badge border border-success text-success px-3 py-2 rounded-pill"><i class="fa-solid fa-check me-1"></i> Today's Attendance Marked</span>
                    <?php endif; ?>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Status</th>
                                <th>Check-in Time</th>
                                <th>Check-out Time</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($attendance_history)): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No attendance records found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($attendance_history as $record): ?>
                                    <tr>
                                        <td class="fw-bold"><?= date('d M Y', strtotime($record['date'])) ?></td>
                                        <td><?= htmlspecialchars($record['day']) ?></td>
                                        <td>
                                            <?php if ($record['status'] === 'Present'): ?>
                                                <span class="badge bg-success rounded-pill px-3 py-2"><i class="fa-solid fa-check me-1"></i> Present</span>
                                            <?php elseif ($record['status'] === 'Absent'): ?>
                                                <span class="badge bg-danger rounded-pill px-3 py-2"><i class="fa-solid fa-xmark me-1"></i> Absent</span>
                                            <?php elseif ($record['status'] === 'Late'): ?>
                                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2"><i class="fa-solid fa-clock me-1"></i> Late</span>
                                            <?php else: ?>
                                                <span class="badge bg-info text-dark rounded-pill px-3 py-2"><i class="fa-solid fa-person-walking-arrow-right me-1"></i> On Leave</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $record['check_in_time'] ? htmlspecialchars(date('h:i A', strtotime($record['check_in_time']))) : '<span class="text-muted">-</span>' ?></td>
                                        <td><?= $record['check_out_time'] ? htmlspecialchars(date('h:i A', strtotime($record['check_out_time']))) : '<span class="text-muted">-</span>' ?></td>
                                        <td><?= $record['remarks'] ? htmlspecialchars($record['remarks']) : '<span class="text-muted">-</span>' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-muted small mt-2"><i class="fa-solid fa-circle-info me-1"></i> Please click 'Mark Present for Today' to register your daily attendance. If you are on an approved leave, you will be automatically marked Absent.</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
