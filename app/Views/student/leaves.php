<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-person-walking-arrow-right text-primary me-2"></i> Leave Management</h2>
        <button class="btn btn-primary-glass" data-bs-toggle="modal" data-bs-target="#requestLeaveModal">
            <i class="fa-solid fa-plus me-1"></i> Request Leave
        </button>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row mb-4 fade-in">
        <div class="col-md-12">
            <div class="glass-panel p-3 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-left: 4px solid var(--bs-primary);">
                <div>
                    <small class="text-muted d-block">Student Name</small>
                    <span class="fw-bold fs-5"><?= htmlspecialchars($this->student_info['first_name'] . ' ' . $this->student_info['last_name']) ?></span>
                </div>
                <div>
                    <small class="text-muted d-block">Register Number</small>
                    <span class="fw-bold"><?= htmlspecialchars($this->student_info['registration_number']) ?></span>
                </div>
                <div>
                    <small class="text-muted d-block">Room Details</small>
                    <span class="fw-bold">
                        <i class="fa-solid fa-bed text-primary me-1"></i> 
                        <?= htmlspecialchars($this->student_info['room_number'] ? $this->student_info['block'] . '-' . $this->student_info['room_number'] : 'Unallocated') ?>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Leave Summary Report -->
    <?php
    $total_leaves = count($leaves);
    $approved_leaves = 0;
    $pending_leaves = 0;
    $rejected_leaves = 0;

    foreach ($leaves as $l) {
        if ($l['status'] === 'approved') $approved_leaves++;
        elseif ($l['status'] === 'pending') $pending_leaves++;
        elseif ($l['status'] === 'rejected') $rejected_leaves++;
    }
    ?>
    <div class="row g-4 mb-4 fade-in">
        <div class="col-md-3">
            <div class="glass-panel p-3 text-center">
                <i class="fa-solid fa-person-walking-arrow-right fa-2x text-primary mb-2"></i>
                <h3 class="fw-bold m-0"><?= $total_leaves ?></h3>
                <p class="text-muted mb-0">Total Applications</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-3 text-center">
                <i class="fa-solid fa-check-circle fa-2x text-success mb-2"></i>
                <h3 class="fw-bold m-0"><?= $approved_leaves ?></h3>
                <p class="text-muted mb-0">Approved Leaves</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-3 text-center">
                <i class="fa-solid fa-clock-rotate-left fa-2x text-warning mb-2"></i>
                <h3 class="fw-bold m-0"><?= $pending_leaves ?></h3>
                <p class="text-muted mb-0">Pending Approvals</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-3 text-center">
                <i class="fa-solid fa-circle-xmark fa-2x text-danger mb-2"></i>
                <h3 class="fw-bold m-0"><?= $rejected_leaves ?></h3>
                <p class="text-muted mb-0">Rejected Leaves</p>
            </div>
        </div>
    </div>

    <div class="glass-panel p-4 fade-in">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold">Leave History</h5>
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-transparent border-glass"><i class="fa-solid fa-search text-muted"></i></span>
                <input type="text" id="leaveSearch" class="form-control glass-input border-glass" placeholder="Search leaves...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="leaveTable" style="color: var(--text-primary);">
                <thead class="border-bottom border-glass">
                    <tr>
                        <th>Student Name</th>
                        <th>Reg No</th>
                        <th>Applied On</th>
                        <th>Leave Date</th>
                        <th>Return Date</th>
                        <th>Total Days</th>
                        <th>Reason</th>
                        <th>Destination</th>
                        <th>Status</th>
                        <th>Comments</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leaves as $leave): ?>
                        <tr>
                            <td class="fw-bold"><?= htmlspecialchars($leave['first_name'] ?? $this->student_info['first_name']) ?> <?= htmlspecialchars($leave['last_name'] ?? $this->student_info['last_name']) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($leave['registration_number'] ?? $this->student_info['registration_number']) ?></td>
                            <td><?= htmlspecialchars(date('d M Y', strtotime($leave['created_at']))) ?></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars(date('d M Y', strtotime($leave['leave_date']))) ?></td>
                            <td class="fw-bold text-primary"><?= htmlspecialchars(date('d M Y', strtotime($leave['return_date']))) ?></td>
                            <td><?= htmlspecialchars($leave['total_days'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($leave['reason']) ?></td>
                            <td><?= htmlspecialchars($leave['destination'] ?? '-') ?></td>
                            <td>
                                <?php if ($leave['status'] === 'approved'): ?>
                                    <span class="badge bg-success">Approved</span>
                                <?php elseif ($leave['status'] === 'rejected'): ?>
                                    <span class="badge bg-danger">Rejected</span>
                                <?php elseif ($leave['status'] === 'returned'): ?>
                                    <span class="badge bg-info text-dark">Returned</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($leave['warden_comments'])): ?>
                                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="popover" title="Warden Comments" data-bs-content="<?= htmlspecialchars($leave['warden_comments']) ?>">
                                        <i class="fa-regular fa-comment"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($leaves)): ?>
                        <tr id="noDataRow">
                            <td colspan="10" class="text-center py-4 text-muted">No leave requests found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Request Leave Modal -->
<div class="modal fade" id="requestLeaveModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-calendar-plus text-primary me-2"></i> Request Leave</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/student/leaves" method="POST" enctype="multipart/form-data" id="leaveForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Student Name</label>
                            <input type="text" class="form-control glass-input bg-light" value="<?= htmlspecialchars($this->student_info['first_name'] . ' ' . $this->student_info['last_name']) ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Student ID / Reg No.</label>
                            <input type="text" class="form-control glass-input bg-light" value="<?= htmlspecialchars($this->student_info['registration_number']) ?>" readonly disabled>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Room Number</label>
                            <?php $room_display = $this->student_info['room_number'] ? $this->student_info['block'] . '-' . $this->student_info['room_number'] : 'Unallocated'; ?>
                            <input type="text" class="form-control glass-input bg-light" value="<?= htmlspecialchars($room_display) ?>" readonly disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Applied Date</label>
                            <input type="text" class="form-control glass-input bg-light" value="<?= date('Y-m-d') ?>" readonly disabled>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Leave Start Date <span class="text-danger">*</span></label>
                            <input type="date" id="leave_date" name="leave_date" class="form-control glass-input" required min="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Return Date <span class="text-danger">*</span></label>
                            <input type="date" id="return_date" name="return_date" class="form-control glass-input" required min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Total Leave Days</label>
                            <input type="text" id="total_days" class="form-control glass-input text-primary fw-bold" readonly placeholder="Auto calculated">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Emergency Contact Number <span class="text-danger">*</span></label>
                            <input type="text" name="emergency_contact" class="form-control glass-input" required pattern="[0-9]{10,15}" placeholder="E.g., 9876543210">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Destination / Address <span class="text-danger">*</span></label>
                        <input type="text" name="destination" class="form-control glass-input" required placeholder="Where are you going?">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Leave Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control glass-input" rows="3" required placeholder="Detailed reason for leave"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Document Upload <span class="text-muted fw-normal">(Medical Certificate - optional)</span></label>
                        <input type="file" name="document" class="form-control glass-input" accept=".jpg,.jpeg,.png,.pdf">
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-glass">Submit Leave Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    [data-theme='dark'] { --invert-icon: 1; }
    .table th, .table td { background-color: transparent !important; color: var(--text-primary); border-bottom-color: var(--border-glass); }
    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Popover init
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl)
        });

        // Search Filter
        const searchInput = document.getElementById('leaveSearch');
        const tableRows = document.querySelectorAll('#leaveTable tbody tr:not(#noDataRow)');
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const term = this.value.toLowerCase();
                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(term) ? '' : 'none';
                });
            });
        }

        // Auto Calculate Total Days
        const leaveDateInput = document.getElementById('leave_date');
        const returnDateInput = document.getElementById('return_date');
        const totalDaysInput = document.getElementById('total_days');

        function calculateDays() {
            if (leaveDateInput.value && returnDateInput.value) {
                const leaveDate = new Date(leaveDateInput.value);
                const returnDate = new Date(returnDateInput.value);
                
                if (returnDate >= leaveDate) {
                    const diffTime = Math.abs(returnDate - leaveDate);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; // Inclusive
                    totalDaysInput.value = diffDays + (diffDays > 1 ? " Days" : " Day");
                } else {
                    totalDaysInput.value = "Invalid Dates";
                }
            } else {
                totalDaysInput.value = "";
            }
        }

        leaveDateInput.addEventListener('change', calculateDays);
        returnDateInput.addEventListener('change', calculateDays);
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
