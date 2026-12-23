<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-user-shield text-primary me-2"></i> Warden Dashboard</h2>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glass-panel p-4 text-center">
                <i class="fa-solid fa-users fa-3x text-primary mb-3"></i>
                <h3 class="fw-bold m-0"><?= $stats['total_students'] ?></h3>
                <p class="text-muted mb-0">Total Students</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-panel p-4 text-center">
                <i class="fa-solid fa-triangle-exclamation fa-3x text-warning mb-3"></i>
                <h3 class="fw-bold m-0"><?= $stats['active_complaints'] ?></h3>
                <p class="text-muted mb-0">Pending Complaints</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-panel p-4 text-center">
                <i class="fa-solid fa-check-double fa-3x text-success mb-3"></i>
                <h3 class="fw-bold m-0"><?= $stats['resolved_complaints'] ?></h3>
                <p class="text-muted mb-0">Resolved Complaints</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
