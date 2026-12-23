<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-clipboard-list text-primary me-2"></i> Manage Complaints</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="glass-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="color: var(--text-primary);">
                <thead class="border-bottom border-glass">
                    <tr>
                        <th>Date</th>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($complaints as $complaint): ?>
                        <tr>
                            <td><?= htmlspecialchars(date('d M', strtotime($complaint['created_at']))) ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($complaint['first_name'] . ' ' . $complaint['last_name']) ?></td>
                            <td>
                                <?php if ($complaint['room_number']): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($complaint['block'] . '-' . $complaint['room_number']) ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($complaint['category']) ?></span></td>
                            <td><?= htmlspecialchars($complaint['description']) ?></td>
                            <td>
                                <?php if ($complaint['status'] === 'resolved'): ?>
                                    <span class="badge bg-success">Resolved</span>
                                <?php elseif ($complaint['status'] === 'in_progress'): ?>
                                    <span class="badge bg-info text-dark">In Progress</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="/shalini_internship/warden/complaints" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="complaint_id" value="<?= $complaint['id'] ?>">
                                    
                                    <select name="status" class="form-select form-select-sm glass-input" style="width: auto; background-color: var(--bg-primary);">
                                        <option value="pending" <?= $complaint['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="in_progress" <?= $complaint['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                        <option value="resolved" <?= $complaint['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary-glass">Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($complaints)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No complaints found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .table th, .table td { background-color: transparent !important; color: var(--text-primary); border-bottom-color: var(--border-glass); }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
