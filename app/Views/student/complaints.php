<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i> My Complaints</h2>
        <button class="btn btn-primary-glass" data-bs-toggle="modal" data-bs-target="#newComplaintModal">
            <i class="fa-solid fa-plus me-1"></i> Register Complaint
        </button>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?= date('d M Y, h:i A', strtotime($complaint['created_at'])) ?></td>
                            <td>
                                <div class="fw-bold"><?= htmlspecialchars($complaint['first_name'] . ' ' . $complaint['last_name']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($complaint['registration_number']) ?></small>
                            </td>
                            <td>
                                <?php if ($complaint['room_number']): ?>
                                    <span class="badge bg-primary">Block <?= htmlspecialchars($complaint['block']) ?> - <?= htmlspecialchars($complaint['room_number']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">Not Assigned</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($complaint['category'])) ?></span></td>
                            <td><?= nl2br(htmlspecialchars($complaint['description'])) ?></td>
                            <td>
                                <?php 
                                    $badgeClass = 'bg-warning text-dark';
                                    if ($complaint['status'] === 'resolved') $badgeClass = 'bg-success';
                                    if ($complaint['status'] === 'in_progress') $badgeClass = 'bg-info text-dark';
                                ?>
                                <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $complaint['status']))) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($complaints)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No complaints registered yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- New Complaint Modal -->
<div class="modal fade" id="newComplaintModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-triangle-exclamation text-primary me-2"></i> New Complaint</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/student/complaints" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control glass-input" required style="background-color: var(--bg-primary);">
                            <option value="Maintenance">Maintenance</option>
                            <option value="Electrical">Electrical</option>
                            <option value="Plumbing">Plumbing</option>
                            <option value="Cleaning">Cleaning</option>
                            <option value="Food">Food / Mess</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control glass-input" rows="4" required placeholder="Describe your issue in detail..."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-glass">Submit Complaint</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    [data-theme='dark'] { --invert-icon: 1; }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
