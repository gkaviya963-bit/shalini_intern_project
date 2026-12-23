<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fee Receipt - <?= htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
            color: #333;
        }
        .receipt-container {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .receipt-header {
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .receipt-logo {
            font-size: 2.5rem;
            color: #0d6efd;
        }
        .receipt-title {
            font-weight: 800;
            color: #212529;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        .info-value {
            font-weight: 700;
            font-size: 1.1rem;
        }
        .table-receipt th {
            background-color: #f8f9fa;
            color: #495057;
            border-bottom: 2px solid #dee2e6;
        }
        .table-receipt td {
            vertical-align: middle;
        }
        .total-row {
            background-color: #f8f9fa;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .footer-note {
            font-size: 0.85rem;
            color: #6c757d;
            text-align: center;
            margin-top: 40px;
            border-top: 1px solid #e9ecef;
            padding-top: 20px;
        }
        @media print {
            body {
                background-color: #fff;
            }
            .receipt-container {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-end mb-3 mt-4 no-print gap-2">
        <a href="/shalini_internship/admin/fees" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back to Fees</a>
        <button onclick="window.print()" class="btn btn-primary fw-bold"><i class="fa-solid fa-print"></i> Print Receipt</button>
    </div>

    <div class="receipt-container">
        <!-- Header -->
        <div class="receipt-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <i class="fa-solid fa-building-user receipt-logo"></i>
                <div>
                    <h3 class="fw-bold mb-0">SMART HOSTEL</h3>
                    <p class="text-muted mb-0 small">123 Education City, Tech Park Avenue</p>
                </div>
            </div>
            <div class="text-end">
                <h2 class="receipt-title mb-1">FEE RECEIPT</h2>
                <p class="text-muted mb-0">Receipt No: <strong>#RC-<?= str_pad($fee['id'], 6, '0', STR_PAD_LEFT) ?></strong></p>
                <p class="text-muted mb-0">Date: <strong><?= date('d M, Y') ?></strong></p>
            </div>
        </div>

        <!-- Student Info -->
        <div class="row mb-5">
            <div class="col-sm-6">
                <p class="info-label mb-1">Billed To:</p>
                <p class="info-value mb-0"><?= htmlspecialchars($fee['first_name'] . ' ' . $fee['last_name']) ?></p>
                <p class="text-muted mb-1">Reg No: <?= htmlspecialchars($fee['registration_number']) ?></p>
                <p class="text-muted mb-0"><i class="fa-solid fa-envelope me-1"></i> <?= htmlspecialchars($fee['email']) ?></p>
                <p class="text-muted"><i class="fa-solid fa-phone me-1"></i> <?= htmlspecialchars($fee['phone']) ?></p>
            </div>
            <div class="col-sm-6 text-sm-end">
                <p class="info-label mb-1">Payment Status:</p>
                <?php if($fee['status'] === 'paid'): ?>
                    <h4 class="text-success fw-bold"><i class="fa-solid fa-circle-check"></i> FULLY PAID</h4>
                <?php elseif($fee['status'] === 'partial'): ?>
                    <h4 class="text-warning fw-bold"><i class="fa-solid fa-circle-half-stroke"></i> PARTIALLY PAID</h4>
                <?php else: ?>
                    <h4 class="text-danger fw-bold"><i class="fa-solid fa-circle-xmark"></i> PENDING</h4>
                <?php endif; ?>
            </div>
        </div>

        <!-- Fee Details -->
        <table class="table table-bordered table-receipt mb-4">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-center">Due Date</th>
                    <th class="text-end">Amount Due</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-bold">Hostel Accommodation Fee</div>
                        <small class="text-muted">Monthly billing cycle payment</small>
                    </td>
                    <td class="text-center"><?= date('d M, Y', strtotime($fee['due_date'])) ?></td>
                    <td class="text-end fw-bold">₹<?= number_format($fee['amount_due'], 2) ?></td>
                </tr>
                <tr>
                    <td colspan="2" class="text-end text-muted">Amount Paid:</td>
                    <td class="text-end text-success fw-bold">- ₹<?= number_format($fee['amount_paid'], 2) ?></td>
                </tr>
                <tr class="total-row">
                    <td colspan="2" class="text-end">Balance Due:</td>
                    <?php $balance = $fee['amount_due'] - $fee['amount_paid']; ?>
                    <td class="text-end <?= $balance > 0 ? 'text-danger' : 'text-success' ?>">₹<?= number_format(max(0, $balance), 2) ?></td>
                </tr>
            </tbody>
        </table>

        <!-- Signatures & Notes -->
        <div class="row mt-5">
            <div class="col-6">
                <p class="mb-5"><strong>Payment Method:</strong> Cash/Online (Processed)</p>
            </div>
            <div class="col-6 text-end">
                <div class="mt-4 border-bottom" style="width: 200px; margin-left: auto;"></div>
                <p class="mt-2 text-muted fw-bold">Authorized Signature</p>
            </div>
        </div>

        <div class="footer-note">
            <p class="mb-0">This is a computer-generated receipt and does not require a physical signature.</p>
            <p>Thank you for choosing Smart Hostel.</p>
        </div>
    </div>
</div>

</body>
</html>
