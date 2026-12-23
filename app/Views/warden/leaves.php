<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-person-walking-arrow-right text-primary me-2"></i> Manage Leaves</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-panel p-4 fade-in">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0 fw-bold">All Leave Requests</h5>
            <div class="input-group" style="max-width: 300px;">
                <span class="input-group-text bg-transparent border-glass"><i class="fa-solid fa-search text-muted"></i></span>
                <input type="text" id="leaveSearch" class="form-control glass-input border-glass" placeholder="Search students, reasons...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="leaveTable" style="color: var(--text-primary);">
                <thead class="border-bottom border-glass">
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Duration</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leaves as $leave): ?>
                        <tr>
                            <td>
                                <small class="text-muted d-block">Applied: <?= htmlspecialchars(date('d M', strtotime($leave['created_at']))) ?></small>
                                <span class="fw-bold text-primary"><?= htmlspecialchars(date('d M', strtotime($leave['leave_date']))) ?></span>
                                <span class="text-muted px-1">to</span>
                                <span class="fw-bold text-primary"><?= htmlspecialchars(date('d M', strtotime($leave['return_date']))) ?></span>
                            </td>
                            <td>
                                <span class="fw-bold"><?= htmlspecialchars($leave['first_name'] . ' ' . $leave['last_name']) ?></span>
                                <br><small class="text-muted"><?= htmlspecialchars($leave['registration_number']) ?></small>
                            </td>
                            <td>
                                <?php if ($leave['room_number']): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($leave['block'] . '-' . $leave['room_number']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= htmlspecialchars($leave['total_days'] ?? '-') ?> Days</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#leaveModal<?= $leave['id'] ?>">
                                    View Details
                                </button>
                                
                                <!-- Details Modal -->
                                <div class="modal fade" id="leaveModal<?= $leave['id'] ?>" tabindex="-1" data-bs-backdrop="false">
                                    <div class="modal-dialog">
                                        <div class="modal-content shadow-lg border-0" style="border-radius: 16px; background-color: #000000 !important; color: #ffffff !important; box-shadow: 0 0 20px rgba(0,0,0,0.5) !important;">
                                            <div class="modal-header border-bottom" style="border-color: #333333 !important;">
                                                <h5 class="modal-title fw-bold text-white">Leave Details</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start p-4">
                                                <div class="mb-4">
                                                    <h6 class="text-uppercase mb-2 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; color: #38bdf8;"><i class="fa-solid fa-note-sticky me-2"></i>Reason for Leave</h6>
                                                    <div class="p-3 rounded" style="background-color: #111111; border: 1px solid #333333 !important; color: #ffffff;">
                                                        <span class="fs-6 fw-medium"><?= nl2br(htmlspecialchars($leave['reason'])) ?></span>
                                                    </div>
                                                </div>
                                                <div class="row mb-4">
                                                    <div class="col-md-6 mb-3 mb-md-0">
                                                        <h6 class="text-uppercase mb-2 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; color: #38bdf8;"><i class="fa-solid fa-location-dot me-2"></i>Destination</h6>
                                                        <div class="fw-bold fs-6 text-white"><?= htmlspecialchars($leave['destination'] ?? 'N/A') ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="text-uppercase mb-2 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; color: #38bdf8;"><i class="fa-solid fa-phone me-2"></i>Emergency Contact</h6>
                                                        <div class="fw-bold fs-6 text-white"><?= htmlspecialchars($leave['emergency_contact'] ?? 'N/A') ?></div>
                                                    </div>
                                                </div>
                                                <?php if(!empty($leave['document_path'])): ?>
                                                    <div class="mb-4">
                                                        <h6 class="text-uppercase mb-2 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; color: #38bdf8;"><i class="fa-solid fa-file-contract me-2"></i>Supporting Document</h6>
                                                        <a href="/shalini_internship/public/assets/uploads/leaves/<?= htmlspecialchars($leave['document_path']) ?>" target="_blank" class="btn btn-primary-glass d-inline-flex align-items-center gap-2">
                                                            <i class="fa-solid fa-file-pdf fs-5 text-white"></i> <span class="text-white">View Certificate</span>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if(!empty($leave['warden_comments'])): ?>
                                                    <div class="alert mt-3 mb-0" style="background-color: #111111; border: 1px solid #333333; color: #ffffff;">
                                                        <h6 class="text-uppercase mb-2 fw-bold" style="font-size: 0.85rem; letter-spacing: 1px; color: #38bdf8;"><i class="fa-solid fa-comment-dots me-2"></i>Warden Comments</h6>
                                                        <div class="fst-italic text-white">"<?= nl2br(htmlspecialchars($leave['warden_comments'])) ?>"</div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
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
                                <form action="/shalini_internship/warden/leaves" method="POST" class="d-flex flex-column gap-2">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="leave_id" value="<?= $leave['id'] ?>">
                                    
                                    <div class="d-flex gap-2">
                                        <select name="status" class="form-select form-select-sm glass-input fw-bold" style="width: auto; background-color: var(--bg-primary); color: var(--text-primary);">
                                            <option value="pending" <?= $leave['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="approved" <?= $leave['status'] === 'approved' ? 'selected' : '' ?>>Approve</option>
                                            <option value="rejected" <?= $leave['status'] === 'rejected' ? 'selected' : '' ?>>Reject</option>
                                            <option value="returned" <?= $leave['status'] === 'returned' ? 'selected' : '' ?>>Returned</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary-glass">Update</button>
                                    </div>
                                    <input type="text" name="warden_comments" class="form-control form-control-sm glass-input border-glass fw-bold" style="color: var(--text-primary);" placeholder="Add comment (optional)" value="<?= htmlspecialchars($leave['warden_comments'] ?? '') ?>">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($leaves)): ?>
                        <tr id="noDataRow">
                            <td colspan="7" class="text-center py-4 text-muted">No leave requests found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table th, .table td { background-color: transparent !important; color: var(--text-primary); border-bottom-color: var(--border-glass); }
    .fade-in { animation: fadeIn 0.5s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    .modal-solid { background-color: #ffffff; }
    [data-theme='dark'] .modal-solid { background-color: #1e293b; }
    
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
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
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
