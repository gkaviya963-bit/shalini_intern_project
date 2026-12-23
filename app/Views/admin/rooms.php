<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-door-open text-primary me-2"></i> Room Management</h2>
        <button class="btn btn-primary-glass" data-bs-toggle="modal" data-bs-target="#addRoomModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Room
        </button>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php 
        $total_rooms = count($rooms);
        $occupied_rooms_count = 0;
        $empty_rooms_count = 0;
        $total_occupancy = 0;
        $total_capacity = 0;
        foreach($rooms as $r) {
            if($r['occupancy'] > 0) {
                $occupied_rooms_count++;
            } else {
                $empty_rooms_count++;
            }
            $total_occupancy += $r['occupancy'];
            $total_capacity += $r['capacity'];
        }
    ?>
    <div class="row row-cols-1 row-cols-md-3 mb-4">
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-primary);">
                <h6 class="text-muted mb-1">Total Rooms</h6>
                <h3 class="mb-0 fw-bold"><?= $total_rooms ?></h3>
            </div>
        </div>
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-info);">
                <h6 class="text-muted mb-1">Total Beds</h6>
                <h3 class="mb-0 fw-bold text-info"><?= $total_capacity ?></h3>
            </div>
        </div>
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-danger);">
                <h6 class="text-muted mb-1">Total Vacancy (Beds)</h6>
                <h3 class="mb-0 fw-bold text-danger"><?= $total_capacity - $total_occupancy ?></h3>
            </div>
        </div>
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-secondary);">
                <h6 class="text-muted mb-1">Occupied Rooms</h6>
                <h3 class="mb-0 fw-bold text-secondary"><?= $occupied_rooms_count ?></h3>
            </div>
        </div>
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-success);">
                <h6 class="text-muted mb-1">Available Rooms</h6>
                <h3 class="mb-0 fw-bold text-success"><?= $empty_rooms_count ?></h3>
            </div>
        </div>
        <div class="col mb-3">
            <div class="glass-panel p-3 text-center" style="border-left: 4px solid var(--bs-warning);">
                <h6 class="text-muted mb-1">Occupied Beds</h6>
                <h3 class="mb-0 fw-bold text-warning"><?= $total_occupancy ?></h3>
            </div>
        </div>
    </div>

    <div class="glass-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="color: var(--text-primary);">
                <thead class="border-bottom border-glass">
                    <tr>
                        <th>Block</th>
                        <th>Floor</th>
                        <th>Room No.</th>
                        <th>Capacity (Beds)</th>
                        <th>Bed Occupancy</th>
                        <th>Available Beds</th>
                        <th>Occupants</th>
                        <th>Type</th>
                        <th>Price/Mo</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td><?= htmlspecialchars($room['block']) ?></td>
                            <td><?= htmlspecialchars($room['floor']) ?></td>
                            <td><span class="badge bg-primary rounded-pill px-3"><?= htmlspecialchars($room['room_number']) ?></span></td>
                            <td><?= htmlspecialchars($room['capacity']) ?></td>
                            <td><?= htmlspecialchars($room['occupancy']) ?> / <?= htmlspecialchars($room['capacity']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($room['capacity'] - $room['occupancy']) ?></span></td>
                            <td>
                                <?php if (!empty($room_occupants[$room['id']])): ?>
                                    <?php foreach($room_occupants[$room['id']] as $occupant_name): ?>
                                        <span class="badge bg-secondary mb-1"><?= htmlspecialchars(trim($occupant_name)) ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($room['type']) ?></td>
                            <td>₹<?= htmlspecialchars(number_format($room['price_per_month'], 2)) ?></td>
                            <td>
                                <?php if ($room['status'] === 'available'): ?>
                                    <span class="badge bg-success">Available</span>
                                <?php elseif ($room['status'] === 'full'): ?>
                                    <span class="badge bg-danger">Full</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Maintenance</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form action="/shalini_internship/admin/rooms" method="POST" class="d-inline" onsubmit="return confirm('Delete this room?');">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="room_id" value="<?= $room['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($rooms)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">No rooms found. Add a room to get started.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-door-open text-primary me-2"></i> Add New Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/admin/rooms" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Block Name</label>
                            <input type="text" name="block" class="form-control glass-input" required placeholder="e.g. A">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Floor</label>
                            <input type="number" name="floor" class="form-control glass-input" required placeholder="e.g. 1">
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Room Number</label>
                            <input type="text" name="room_number" class="form-control glass-input" required placeholder="e.g. 101">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Capacity (Beds)</label>
                            <input type="number" name="capacity" class="form-control glass-input" required min="1" value="2">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-control glass-input" required style="background-color: var(--bg-primary);">
                                <option value="Non-AC">Non-AC</option>
                                <option value="AC">AC</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price per Month (₹)</label>
                            <input type="number" name="price_per_month" class="form-control glass-input" required step="0.01">
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-glass">Save Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    [data-theme='dark'] {
        --invert-icon: 1;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(99, 102, 241, 0.05);
    }
    .table th, .table td {
        background-color: transparent !important;
        color: var(--text-primary);
        border-bottom-color: var(--border-glass);
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
