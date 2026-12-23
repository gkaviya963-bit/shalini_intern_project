<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-bed text-primary me-2"></i> Room Allotment</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row">
        <!-- Unallocated Students -->
        <div class="col-md-5">
            <div class="glass-panel p-4 h-100">
                <h5 class="fw-bold mb-4 border-bottom border-glass pb-2">Unallocated Students</h5>
                
                <?php if (empty($unallocated_students)): ?>
                    <p class="text-muted text-center py-4">All students have been allocated a room.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush" style="background: transparent;">
                        <?php foreach ($unallocated_students as $student): ?>
                            <div class="list-group-item bg-transparent border-glass px-0 py-3 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <?php
                                        $photo_src = $student['photo'] ?? 'default_avatar.png';
                                        if (!filter_var($photo_src, FILTER_VALIDATE_URL)) {
                                            $photo_src = '/shalini_internship/public/assets/uploads/' . $photo_src;
                                        }
                                    ?>
                                    <img src="<?= htmlspecialchars($photo_src) ?>" alt="Photo" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid var(--bs-primary);">
                                    <div>
                                        <h6 class="m-0 fw-bold"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></h6>
                                        <small class="text-muted">Reg No: <?= htmlspecialchars($student['registration_number']) ?></small>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-primary-glass" onclick="allocateRoom('<?= $student['id'] ?>', '<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>')">
                                    Allocate <i class="fa-solid fa-arrow-right ms-1"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Available Rooms -->
        <div class="col-md-7">
            <div class="glass-panel p-4 h-100">
                <h5 class="fw-bold mb-4 border-bottom border-glass pb-2">Available Rooms & Vacancies</h5>
                
                <?php if (empty($available_rooms)): ?>
                    <p class="text-muted text-center py-4">No rooms available currently.</p>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($available_rooms as $room): ?>
                            <?php $vacancy = $room['capacity'] - $room['occupancy']; ?>
                            <div class="col-md-6">
                                <div class="card h-100 border-glass bg-glass" style="background: rgba(255,255,255,0.05);">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="card-title fw-bold m-0 text-primary">Block <?= htmlspecialchars($room['block']) ?> - <?= htmlspecialchars($room['room_number']) ?></h5>
                                            <span class="badge bg-success rounded-pill"><?= $vacancy ?> Beds Available</span>
                                        </div>
                                        <p class="card-text small text-muted mb-1"><i class="fa-solid fa-users me-1"></i> Capacity: <?= htmlspecialchars($room['capacity']) ?> | Occupancy: <?= htmlspecialchars($room['occupancy']) ?></p>
                                        <p class="card-text small text-muted mb-0"><i class="fa-solid fa-fan me-1"></i> Type: <?= htmlspecialchars($room['type']) ?> | Price: ₹<?= htmlspecialchars(number_format($room['price_per_month'])) ?>/mo</p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Allocation Modal -->
<div class="modal fade" id="allocationModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-bed text-primary me-2"></i> Allocate Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/admin/allotment" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="allocate">
                    <input type="hidden" name="student_id" id="alloc_student_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Student Name</label>
                        <input type="text" id="alloc_student_name" class="form-control glass-input" readonly>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Select Available Room</label>
                        <select name="room_id" class="form-control glass-input" required style="background-color: var(--bg-primary);">
                            <option value="">-- Choose a Room --</option>
                            <?php foreach ($available_rooms as $room): ?>
                                <?php $vacancy = $room['capacity'] - $room['occupancy']; ?>
                                <option value="<?= $room['id'] ?>">Block <?= htmlspecialchars($room['block']) ?> - Room <?= htmlspecialchars($room['room_number']) ?> (<?= $vacancy ?> beds left)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-glass">Confirm Allocation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function allocateRoom(student_id, student_name) {
    document.getElementById('alloc_student_id').value = student_id;
    document.getElementById('alloc_student_name').value = student_name;
    var modal = new bootstrap.Modal(document.getElementById('allocationModal'));
    modal.show();
}
</script>

<style>
    [data-theme='dark'] {
        --invert-icon: 1;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
