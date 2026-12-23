<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-calendar-check text-primary me-2"></i> Mark Attendance</h2>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm border-0"><i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm border-0"><i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-panel p-4 mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-bold">Select Date</label>
                <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($selected_date) ?>" max="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-filter me-2"></i> Filter</button>
            </div>
        </form>
    </div>

    <div class="glass-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID / Reg No</th>
                        <th>Student Name</th>
                        <th>Block</th>
                        <th>Room</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Notes</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <span class="text-muted small">ID: <?= $student['id'] ?></span><br>
                                <span class="fw-bold"><?= htmlspecialchars($student['registration_number'] ?? 'N/A') ?></span>
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                            <td><?= $student['block'] ? htmlspecialchars($student['block']) : '<span class="text-muted">-</span>' ?></td>
                            <td><?= $student['room_number'] ? htmlspecialchars($student['room_number']) : '<span class="text-muted">Unallocated</span>' ?></td>
                            <td class="text-primary fw-bold"><?= htmlspecialchars(date('d M Y', strtotime($selected_date))) ?></td>
                            <td colspan="5" class="p-0">
                                <form method="POST" class="d-flex align-items-center m-0 p-2 gap-2" style="background: transparent;">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                    <input type="hidden" name="action" value="mark_attendance">
                                    <input type="hidden" name="date" value="<?= htmlspecialchars($selected_date) ?>">
                                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                    
                                    <!-- Status -->
                                    <select name="status" class="form-select form-select-sm fw-bold" style="width: 110px; background-color: var(--bg-primary); color: var(--text-primary);">
                                        <option value="Present" <?= $student['current_status'] === 'Present' ? 'selected' : '' ?>>Present</option>
                                        <option value="Absent" <?= $student['current_status'] === 'Absent' ? 'selected' : '' ?>>Absent</option>
                                        <option value="Late" <?= $student['current_status'] === 'Late' ? 'selected' : '' ?>>Late</option>
                                        <option value="On Leave" <?= $student['current_status'] === 'On Leave' ? 'selected' : '' ?>>On Leave</option>
                                    </select>

                                    <!-- Check In -->
                                    <input type="time" name="check_in_time" class="form-control form-control-sm time-picker fw-bold" style="width: 100px; background-color: var(--bg-primary); color: var(--text-primary);" value="<?= htmlspecialchars($student['check_in_time'] ?? '') ?>" placeholder="In">

                                    <!-- Check Out -->
                                    <input type="time" name="check_out_time" class="form-control form-control-sm time-picker fw-bold" style="width: 100px; background-color: var(--bg-primary); color: var(--text-primary);" value="<?= htmlspecialchars($student['check_out_time'] ?? '') ?>" placeholder="Out">

                                    <!-- Notes -->
                                    <input type="text" name="remarks" class="form-control form-control-sm flex-grow-1 fw-bold white-placeholder" style="min-width: 120px; background-color: var(--bg-primary); color: var(--text-primary);" placeholder="Optional notes..." value="<?= htmlspecialchars($student['remarks'] ?? '') ?>">

                                    <!-- Action -->
                                    <button type="submit" class="btn btn-sm btn-primary-glass px-3"><i class="fa-solid fa-save"></i> Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php if (empty($students)): ?>
                <div class="text-center py-4 text-muted">
                    <i class="fa-solid fa-users-slash fa-3x mb-3"></i>
                    <h5>No students found</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    flatpickr(".time-picker", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i", // Internal format (24hr)
        time_24hr: false,
        altInput: true,
        altFormat: "h:i K", // Display format (12hr AM/PM)
        allowInput: true
    });
});
</script><style>
    .white-placeholder::placeholder {
        color: var(--text-primary) !important;
        opacity: 0.9 !important;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
