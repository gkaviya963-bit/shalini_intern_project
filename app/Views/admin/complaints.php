<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i> Complaints Management</h2>
        <span class="text-muted"><?= date('l, F j, Y') ?></span>
    </div>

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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($complaints)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No complaints found.</td>
                        </tr>
                    <?php else: ?>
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
                                        $badgeClass = 'bg-warning';
                                        if ($complaint['status'] === 'resolved') $badgeClass = 'bg-success';
                                        if ($complaint['status'] === 'in_progress') $badgeClass = 'bg-info';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $complaint['status']))) ?></span>
                                </td>
                                <td>
                                    <form method="POST" action="?url=admin/complaints" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="complaint_id" value="<?= $complaint['id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                                            <option value="pending" <?= $complaint['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                                            <option value="in_progress" <?= $complaint['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                                            <option value="resolved" <?= $complaint['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
