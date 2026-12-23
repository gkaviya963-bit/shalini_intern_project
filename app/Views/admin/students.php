<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-users text-primary me-2"></i> Profiles Directory</h2>
        <div>
            <a href="/shalini_internship/admin/students?export=csv" class="btn btn-outline-primary me-2 border-glass bg-glass text-primary">
                <i class="fa-solid fa-file-csv me-1"></i> Export CSV
            </a>
            <button class="btn btn-primary-glass" data-bs-toggle="modal" data-bs-target="#addStudentModal">
                <i class="fa-solid fa-user-plus me-1"></i> Register Profile
            </button>
        </div>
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
                        <th>Reg No.</th>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Aadhaar No.</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><span class="badge bg-primary rounded-pill px-2"><?= htmlspecialchars($student['registration_number']) ?></span></td>
                            <td>
                                <?php
                                    $photo_src = $student['photo'] ?? 'default_avatar.png';
                                    if (!filter_var($photo_src, FILTER_VALIDATE_URL)) {
                                        $photo_src = '/shalini_internship/public/assets/uploads/' . $photo_src;
                                    }
                                ?>
                                <div class="d-flex align-items-center gap-1">
                                    <img src="<?= htmlspecialchars($photo_src) ?>" alt="Photo" class="rounded-2 student-thumb" style="width: 40px; height: 50px; object-fit: cover; border: 2px solid var(--border-glass); box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <button class="btn btn-sm btn-photo-cam" title="Change Photo"
                                        onclick="openPhotoModal('<?= $student['id'] ?>', '<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>', '<?= htmlspecialchars($photo_src) ?>')">
                                        <i class="fa-solid fa-camera"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="fw-bold"><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['aadhaar_number'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($student['phone']) ?></td>
                            <td><small><?= htmlspecialchars($student['address'] ?? 'N/A') ?></small></td>
                            <td>
                                <?php if ($student['room_number']): ?>
                                    <span class="badge bg-info text-dark"><?= htmlspecialchars($student['block'] . '-' . $student['room_number']) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Unallocated</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($student['account_status'] === 'active'): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?= htmlspecialchars(ucfirst($student['account_status'])) ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <button class="btn btn-sm btn-info text-white" title="View" onclick="viewStudent('<?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?>', '<?= htmlspecialchars($student['email']) ?>', '<?= htmlspecialchars($student['phone']) ?>', '<?= htmlspecialchars($student['pan_card'] ?? '') ?>', '<?= htmlspecialchars($student['employee_id'] ?? '') ?>', '<?= htmlspecialchars($student['room_number'] ? $student['block'].'-'.$student['room_number'] : 'Unallocated') ?>', '<?= htmlspecialchars($student['aadhaar_number'] ?? '') ?>', '<?= htmlspecialchars($student['address'] ?? '') ?>')"><i class="fa-solid fa-eye"></i></button>
                                    <button class="btn btn-sm btn-warning text-white" title="Edit Profile" onclick="editStudent('<?= $student['id'] ?>', '<?= $student['user_id'] ?>', '<?= htmlspecialchars($student['first_name']) ?>', '<?= htmlspecialchars($student['account_status']) ?>', '<?= htmlspecialchars($student['room_id'] ?? '') ?>', '<?= htmlspecialchars($photo_src) ?>')"><i class="fa-solid fa-pen-to-square"></i></button>
                                    <a href="/shalini_internship/admin/student_pdf?id=<?= $student['id'] ?>" target="_blank" class="btn btn-sm btn-secondary" title="Generate PDF"><i class="fa-solid fa-file-pdf"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if(empty($students)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">No profiles registered yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Profile Modal -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus text-primary me-2"></i> Register New Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/admin/students" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="register">
                    
                    <h6 class="fw-bold mb-3 text-primary border-bottom border-glass pb-2">Login Credentials</h6>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Default Password</label>
                            <input type="text" name="password" class="form-control glass-input" value="password123" readonly>
                        </div>
                    </div>
                    
                    <h6 class="fw-bold mb-3 text-primary border-bottom border-glass pb-2 mt-4">Personal Details</h6>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Registration No.</label>
                            <input type="text" name="registration_number" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Profile Photo</label>
                            <input type="file" name="photo" class="form-control glass-input" accept="image/*">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control glass-input" required style="background-color: var(--bg-primary);">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date of Birth</label>
                            <input type="date" name="dob" class="form-control glass-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control glass-input" required>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-primary border-bottom border-glass pb-2 mt-4">Additional Details</h6>
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Address Proof</label>
                            <input type="text" name="address_proof" class="form-control glass-input" placeholder="e.g. Aadhar No / Document">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">PAN Card No.</label>
                            <input type="text" name="pan_card" class="form-control glass-input">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Employee ID <small class="text-muted">(If applicable)</small></label>
                            <input type="text" name="employee_id" class="form-control glass-input">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 text-primary border-bottom border-glass pb-2 mt-4">Hostel Allocation</h6>
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <label class="form-label">Assign Room</label>
                            <select name="room_id" class="form-control glass-input" style="background-color: var(--bg-primary);">
                                <option value="">-- No Room Assigned Initially --</option>
                                <?php foreach($rooms as $room): ?>
                                    <?php if($room['occupancy'] < $room['capacity'] && $room['status'] === 'available'): ?>
                                        <option value="<?= $room['id'] ?>">Block <?= htmlspecialchars($room['block']) ?> - Room <?= htmlspecialchars($room['room_number']) ?> (<?= $room['capacity'] - $room['occupancy'] ?> beds left)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <small class="text-muted">Only available rooms are shown.</small>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary-glass btn-lg">Register Profile & Create Account</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- View Profile Modal -->
<div class="modal fade" id="viewStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-user text-primary me-2"></i> Profile Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <p><strong>Name:</strong> <span id="v_name"></span></p>
                <p><strong>Email:</strong> <span id="v_email"></span></p>
                <p><strong>Phone:</strong> <span id="v_phone"></span></p>
                <p><strong>Address:</strong> <span id="v_address"></span></p>
                <p><strong>Aadhaar No:</strong> <span id="v_aadhaar"></span></p>
                <p><strong>PAN Card:</strong> <span id="v_pan"></span></p>
                <p><strong>Employee ID:</strong> <span id="v_emp"></span></p>
                <p><strong>Room:</strong> <span id="v_room"></span></p>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square text-warning me-2"></i> Edit Profile: <span id="e_name"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body">
                <form action="/shalini_internship/admin/students" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="student_id" id="e_student_id">
                    <input type="hidden" name="user_id" id="e_user_id">

                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fa-solid fa-camera me-1 text-warning"></i> Update Profile Photo</label>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <img id="e_photo_preview" src="" alt="Current Photo" class="rounded-3 shadow"
                                style="width: 70px; height: 85px; object-fit: cover; border: 3px solid rgba(99,102,241,0.5);">
                            <div class="flex-grow-1">
                                <input type="file" name="new_photo" id="e_photo_input" class="form-control glass-input" accept="image/*"
                                    onchange="previewEditPhoto(this)">
                                <small class="text-muted">Leave empty to keep current photo.</small>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Account Status</label>
                        <select name="account_status" id="e_status" class="form-control glass-input" required style="background-color: var(--bg-primary);">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Reassign Room</label>
                        <select name="room_id" id="e_room" class="form-control glass-input" style="background-color: var(--bg-primary);">
                            <option value="">-- Unallocated --</option>
                            <?php foreach($rooms as $room): ?>
                                <option value="<?= $room['id'] ?>">Block <?= htmlspecialchars($room['block']) ?> - Room <?= htmlspecialchars($room['room_number']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning text-dark fw-bold border-0"><i class="fa-solid fa-save me-1"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Photo Edit Modal -->
<div class="modal fade" id="photoEditModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content glass-panel" style="background: var(--bg-primary);">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-camera text-primary me-2"></i> Change Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter: invert(var(--invert-icon, 0));"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-2 fw-bold" id="pm_name" style="color: var(--text-primary);"></p>

                <!-- Current Photo -->
                <div class="mb-3 position-relative d-inline-block">
                    <img id="pm_current_photo" src="" alt="Current"
                        class="rounded-circle shadow-lg"
                        style="width: 110px; height: 110px; object-fit: cover; border: 4px solid rgba(99,102,241,0.6);">
                    <span class="position-absolute bottom-0 end-0 badge bg-primary rounded-circle p-1" style="font-size:0.7rem;">Current</span>
                </div>

                <!-- Preview after selecting new -->
                <div id="pm_preview_wrap" class="mb-3" style="display:none;">
                    <p class="text-muted" style="font-size:0.8rem;">New Photo Preview:</p>
                    <img id="pm_preview" src="" alt="Preview"
                        class="rounded-circle shadow"
                        style="width: 110px; height: 110px; object-fit: cover; border: 4px solid #22c55e;">
                </div>

                <form action="/shalini_internship/admin/students" method="POST" enctype="multipart/form-data" id="photoEditForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="update_photo">
                    <input type="hidden" name="student_id" id="pm_student_id">

                    <label class="btn btn-outline-primary w-100 mb-2" for="pm_file_input">
                        <i class="fa-solid fa-upload me-1"></i> Choose New Photo
                    </label>
                    <input type="file" name="new_photo" id="pm_file_input" accept="image/*"
                        style="display:none;" onchange="previewPhotoModal(this)">

                    <button type="submit" class="btn btn-primary-glass w-100" id="pm_save_btn" style="display:none;">
                        <i class="fa-solid fa-save me-1"></i> Save Photo
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewStudent(name, email, phone, pan, emp, room, aadhaar, address) {
    document.getElementById('v_name').innerText = name;
    document.getElementById('v_email').innerText = email;
    document.getElementById('v_phone').innerText = phone;
    document.getElementById('v_address').innerText = address || 'N/A';
    document.getElementById('v_aadhaar').innerText = aadhaar || 'N/A';
    document.getElementById('v_pan').innerText = pan || 'N/A';
    document.getElementById('v_emp').innerText = emp || 'N/A';
    document.getElementById('v_room').innerText = room;
    var modal = new bootstrap.Modal(document.getElementById('viewStudentModal'));
    modal.show();
}

function editStudent(student_id, user_id, name, status, room_id, photo_url) {
    document.getElementById('e_student_id').value = student_id;
    document.getElementById('e_user_id').value = user_id;
    document.getElementById('e_name').innerText = name;
    document.getElementById('e_status').value = status;
    document.getElementById('e_room').value = room_id;
    // Set photo preview
    var preview = document.getElementById('e_photo_preview');
    preview.src = photo_url || '/shalini_internship/public/assets/uploads/default_avatar.png';
    // Reset file input
    document.getElementById('e_photo_input').value = '';
    var modal = new bootstrap.Modal(document.getElementById('editStudentModal'));
    modal.show();
}

function openPhotoModal(student_id, name, photo_url) {
    document.getElementById('pm_student_id').value = student_id;
    document.getElementById('pm_name').innerText = name;
    document.getElementById('pm_current_photo').src = photo_url;
    document.getElementById('pm_preview_wrap').style.display = 'none';
    document.getElementById('pm_save_btn').style.display = 'none';
    document.getElementById('pm_file_input').value = '';
    var modal = new bootstrap.Modal(document.getElementById('photoEditModal'));
    modal.show();
}

function previewPhotoModal(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('pm_preview').src = e.target.result;
            document.getElementById('pm_preview_wrap').style.display = 'block';
            document.getElementById('pm_save_btn').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewEditPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('e_photo_preview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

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
    .btn-photo-cam {
        background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(236,72,153,0.2));
        border: 1px solid rgba(99,102,241,0.4);
        color: #818cf8;
        border-radius: 8px;
        padding: 3px 7px;
        font-size: 0.75rem;
        transition: all 0.2s ease;
        line-height: 1;
    }
    .btn-photo-cam:hover {
        background: linear-gradient(135deg, rgba(99,102,241,0.5), rgba(236,72,153,0.5));
        color: #fff;
        transform: scale(1.1);
        box-shadow: 0 0 10px rgba(99,102,241,0.5);
    }
    .student-thumb {
        transition: transform 0.2s ease;
    }
    .student-thumb:hover {
        transform: scale(1.15);
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
