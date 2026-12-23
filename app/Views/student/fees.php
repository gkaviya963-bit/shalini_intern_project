<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-money-bill-wave text-info me-2"></i> Fees Management</h2>
        <span class="text-muted"><?= date('l, F j, Y') ?></span>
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

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="glass-panel p-4 text-center border-start border-danger border-4 h-100">
                <h6 class="text-muted mb-2">Total Outstanding Balance</h6>
                <h2 class="fw-bold text-danger m-0">₹<?= number_format($total_pending) ?></h2>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="glass-panel p-4 text-center border-start border-success border-4 h-100">
                <h6 class="text-muted mb-2">Total Amount Paid</h6>
                <h2 class="fw-bold text-success m-0">₹<?= number_format($total_paid ?? 0) ?></h2>
            </div>
        </div>
    </div>

    <div class="glass-panel p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Due Date</th>
                        <th>Amount Due</th>
                        <th>Amount Paid</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fees)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No fee records found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($fees as $fee): ?>
                            <tr>
                                <td><?= date('d M Y', strtotime($fee['due_date'])) ?></td>
                                <td>₹<?= number_format($fee['amount_due']) ?></td>
                                <td><span class="text-success">₹<?= number_format($fee['amount_paid']) ?></span></td>
                                <td>
                                    <?php 
                                        $badgeClass = 'bg-warning text-dark';
                                        if ($fee['status'] === 'paid') $badgeClass = 'bg-success';
                                        elseif ($fee['status'] === 'partial') $badgeClass = 'bg-info';
                                        elseif (strtotime($fee['due_date']) < time() && $fee['status'] !== 'paid') $badgeClass = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#breakdownModal<?= $fee['id'] ?>" title="View Breakdown"><?= htmlspecialchars(ucfirst($fee['status'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($fee['status'] !== 'paid'): ?>
                                    <form method="POST" action="/shalini_internship/student/fees" class="d-flex align-items-center gap-2">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                                        <input type="hidden" name="action" value="pay_fee">
                                        <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                                        <div class="input-group input-group-sm" style="width: 220px;">
                                            <span class="input-group-text">₹</span>
                                            <input type="number" name="amount" class="form-control" placeholder="Pay Amount" max="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" value="<?= $fee['amount_due'] - $fee['amount_paid'] ?>" required>
                                            <button type="submit" class="btn btn-primary" onclick="return confirm('Simulate paying this amount online?')">Pay Now</button>
                                        </div>
                                    </form>
                                    <?php else: ?>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="text-muted"><i class="fa-solid fa-check-circle text-success"></i> Fully Paid</span>
                                            <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#receiptModal<?= $fee['id'] ?>"><i class="fa-solid fa-receipt"></i> Receipt</button>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modals for Breakdown and Receipt -->
    <?php foreach ($fees as $fee): ?>
        <!-- Breakdown Modal -->
        <div class="modal fade" id="breakdownModal<?= $fee['id'] ?>" tabindex="-1" aria-labelledby="breakdownModalLabel<?= $fee['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-panel">
                    <div class="modal-header border-bottom border-glass">
                        <h5 class="modal-title text-dark" id="breakdownModalLabel<?= $fee['id'] ?>">Fee Breakdown</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-dark">
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <?php
                                    $base_rent = 0; $mess = 0; $maint = 0; $category = 'Standard Room';
                                    if ($fee['amount_due'] <= 1000) {
                                        $category = 'Short Term / Guest Room';
                                        $base_rent = $fee['amount_due'] * 0.5; $mess = $fee['amount_due'] * 0.3; $maint = $fee['amount_due'] * 0.2;
                                    } elseif ($fee['amount_due'] <= 3000) {
                                        $category = 'Shared Room (Non-AC)';
                                        $base_rent = $fee['amount_due'] * 0.5; $mess = $fee['amount_due'] * 0.4; $maint = $fee['amount_due'] * 0.1;
                                    } elseif ($fee['amount_due'] <= 5000) {
                                        $category = 'Standard Room (Non-AC)';
                                        $base_rent = 2500; $mess = 2000; $maint = 500;
                                    } elseif ($fee['amount_due'] <= 7500) {
                                        $category = 'Premium Room (Attached Bath)';
                                        $base_rent = 4000; $mess = 2500; $maint = 1000;
                                    } else {
                                        $category = 'AC Room (Single)';
                                        $base_rent = 5000; $mess = 3000; $maint = 2000;
                                    }
                                ?>
                                <tr>
                                    <td colspan="2" class="text-center pb-3 border-bottom border-glass">
                                        <span class="badge bg-primary px-3 py-2"><?= $category ?></span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="pt-3">Room Rent</td>
                                    <td class="text-end pt-3">₹ <?= number_format($base_rent, 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Food / Mess</td>
                                    <td class="text-end">₹ <?= number_format($mess, 2) ?></td>
                                </tr>
                                <tr>
                                    <td>Maintenance & Amenities</td>
                                    <td class="text-end">₹ <?= number_format($maint, 2) ?></td>
                                </tr>
                                <tr class="border-top border-glass">
                                    <th class="pt-3">Total Amount</th>
                                    <th class="text-end pt-3 text-primary">₹ <?= number_format($fee['amount_due'], 2) ?></th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt Modal -->
        <div class="modal fade" id="receiptModal<?= $fee['id'] ?>" tabindex="-1" aria-labelledby="receiptModalLabel<?= $fee['id'] ?>" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content glass-panel">
                    <div class="modal-header border-bottom border-glass">
                        <h5 class="modal-title text-dark" id="receiptModalLabel<?= $fee['id'] ?>"><i class="fa-solid fa-file-invoice text-success me-2"></i> Payment Receipt</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center py-4 text-dark">
                        <div class="mb-3">
                            <i class="fa-solid fa-circle-check text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-1">Payment Successful</h4>
                        <p class="text-muted mb-4">Transaction completed for Fee ID: #<?= $fee['id'] ?></p>
                        
                        <div class="p-3 rounded text-start mb-3 border" style="background: rgba(0,0,0,0.03);">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Date Paid:</span>
                                <span><?= date('d/m/Y', strtotime($fee['due_date'])) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Amount Paid:</span>
                                <span class="fw-bold text-success">₹ <?= number_format($fee['amount_paid'], 2) ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Status:</span>
                                <span class="badge bg-success">Paid</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary" onclick="window.print()">
                            <i class="fa-solid fa-print me-2"></i> Print Receipt
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
