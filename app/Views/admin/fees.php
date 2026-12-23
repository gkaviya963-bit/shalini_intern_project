<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i> Fees Management</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?= htmlspecialchars($success) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4 justify-content-center">
        <div class="col-md-4 mb-3">
            <div class="glass-panel p-4 text-center border-start border-primary border-4 h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-file-invoice-dollar fa-2x text-primary"></i>
                </div>
                <h6 class="text-muted mb-2 mt-2">Total Amount</h6>
                <h2 class="fw-bold text-primary m-0">₹<?= number_format($total_expected) ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="glass-panel p-4 text-center border-start border-success border-4 h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-indian-rupee-sign fa-2x text-success"></i>
                </div>
                <h6 class="text-muted mb-2 mt-2">Total Amount Collected</h6>
                <h2 class="fw-bold text-success m-0">₹<?= number_format($total_collected) ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="glass-panel p-4 text-center border-start border-danger border-4 h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-triangle-exclamation fa-2x text-danger"></i>
                </div>
                <h6 class="text-muted mb-2 mt-2">Total Outstanding Dues</h6>
                <h2 class="fw-bold text-danger m-0">₹<?= number_format($total_pending) ?></h2>
            </div>
        </div>
    </div>

    <?php 
        $fully_paid = [];
        $partially_paid = [];
        $unpaid = [];

        if (!empty($all_fees)) {
            foreach ($all_fees as $fee) {
                $due = (float)$fee['amount_due'];
                $paid = (float)$fee['amount_paid'];
                
                if ($paid >= $due) {
                    $fully_paid[] = $fee;
                } elseif ($paid > 0 && $paid < $due) {
                    $partially_paid[] = $fee;
                } else {
                    $unpaid[] = $fee;
                }
            }
        }
    ?>

    <!-- Unpaid Section -->
    <div class="glass-panel p-4 mb-4 border-start border-danger border-4">
        <h5 class="fw-bold mb-4 text-danger border-bottom border-glass pb-2"><i class="fa-solid fa-circle-exclamation me-2"></i> Unpaid Dues</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Due Date</th>
                        <th>Student</th>
                        <th>Amount Due</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($unpaid)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No unpaid records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($unpaid as $fee): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($fee['due_date'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($fee['registration_number']) ?></small>
                                </td>
                                <td>₹<?= number_format($fee['amount_due']) ?></td>
                                <td><span class="text-success fw-bold">₹<?= number_format($fee['amount_paid']) ?></span></td>
                                <td><span class="badge bg-warning text-dark px-3 py-2">Pending</span></td>
                                <td>
                                    <form method="POST" action="/shalini_internship/admin/fees" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="action" value="update_payment">
                                        <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                                        <div class="input-group input-group-sm" style="width: 200px;">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="amount_paid" class="form-control" placeholder="Pay Amount" max="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" required>
                                            <button type="submit" class="btn btn-primary">Pay</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Partially Paid Section -->
    <div class="glass-panel p-4 mb-4 border-start border-info border-4">
        <h5 class="fw-bold mb-4 text-info border-bottom border-glass pb-2"><i class="fa-solid fa-star-half-stroke me-2"></i> Partially Paid</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Due Date</th>
                        <th>Student</th>
                        <th>Amount Due</th>
                        <th>Amount Paid</th>
                        <th>Remaining</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($partially_paid)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No partially paid records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($partially_paid as $fee): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($fee['due_date'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($fee['registration_number']) ?></small>
                                </td>
                                <td>₹<?= number_format($fee['amount_due']) ?></td>
                                <td><span class="text-success fw-bold">₹<?= number_format($fee['amount_paid']) ?></span></td>
                                <td><span class="text-danger fw-bold">₹<?= number_format($fee['amount_due'] - $fee['amount_paid']) ?></span></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <form method="POST" action="/shalini_internship/admin/fees" class="d-flex align-items-center m-0">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                            <input type="hidden" name="action" value="update_payment">
                                            <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                                            <div class="input-group input-group-sm" style="width: 200px;">
                                                <span class="input-group-text">₹</span>
                                                <input type="number" name="amount_paid" class="form-control" placeholder="Pay Balance" max="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" required>
                                                <button type="submit" class="btn btn-primary">Pay</button>
                                            </div>
                                        </form>
                                        <a href="/shalini_internship/admin/receipt?id=<?= $fee['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary" title="Print Receipt"><i class="fa-solid fa-print"></i></a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Fully Paid Section -->
    <div class="glass-panel p-4 mb-4 border-start border-success border-4">
        <h5 class="fw-bold mb-4 text-success border-bottom border-glass pb-2"><i class="fa-solid fa-check-circle me-2"></i> Fully Paid</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date Paid</th>
                        <th>Student</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fully_paid)): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">No fully paid records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($fully_paid as $fee): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($fee['updated_at'] ?? $fee['due_date'])) ?></td>
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($fee['registration_number']) ?></small>
                                </td>
                                <td><span class="text-success fw-bold">₹<?= number_format($fee['amount_paid']) ?></span></td>
                                <td><span class="badge bg-success px-3 py-2">Paid</span></td>
                                <td>
                                    <a href="/shalini_internship/admin/receipt?id=<?= $fee['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary fw-bold px-3"><i class="fa-solid fa-print"></i> Receipt</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Generate Fee Modal -->
<div class="modal fade" id="generateFeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content glass-panel">
            <div class="modal-header border-bottom border-glass">
                <h5 class="modal-title fw-bold text-dark"><i class="fa-solid fa-file-invoice text-primary me-2"></i> Generate Fee Invoice</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-dark">
                <form action="/shalini_internship/admin/fees" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    <input type="hidden" name="action" value="generate_fee">
                    
                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Select Student</label>
                        <select name="student_id" class="form-select glass-input text-dark" required>
                            <option value="">-- Choose a Student --</option>
                            <?php foreach ($students as $stu): ?>
                                <option value="<?= $stu['id'] ?>">
                                    <?= htmlspecialchars($stu['first_name'] . ' ' . $stu['last_name'] . ' (' . $stu['registration_number'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-bold">Amount Due (₹)</label>
                        <input type="number" name="amount_due" class="form-control glass-input text-dark" placeholder="e.g. 5000" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-bold">Due Date</label>
                        <input type="date" name="due_date" class="form-control glass-input text-dark" required>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary fw-bold">Generate Invoice</button>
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
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
