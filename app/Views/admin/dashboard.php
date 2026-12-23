<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-chart-line text-primary me-2"></i> Admin Dashboard</h2>
        <span class="text-muted"><?= date('l, F j, Y') ?></span>
    </div>

    <!-- Quick Links (Large Cards with Descriptions) -->
    <h4 class="fw-bold mb-3"><i class="fa-solid fa-link text-primary me-2"></i> Quick Actions & Modules</h4>
    <div class="row g-4 mb-5">

        <div class="col-md-4 col-sm-6">
            <a href="/shalini_internship/admin/attendance" class="text-decoration-none text-dark">
                <div class="glass-panel p-4 text-center h-100">
                    <div class="icon-box">
                        <i class="fa-solid fa-calendar-check fa-2x text-warning"></i>
                    </div>
                    <h3 class="fw-bold m-0 mt-2">Daily</h3>
                    <p class="text-muted mb-0">Attendance</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 col-sm-6">
            <a href="/shalini_internship/admin/leaves" class="text-decoration-none text-dark">
                <div class="glass-panel p-4 text-center h-100">
                    <div class="icon-box">
                        <i class="fa-solid fa-person-walking-arrow-right fa-2x text-danger"></i>
                    </div>
                    <h3 class="fw-bold m-0 mt-2">Track</h3>
                    <p class="text-muted mb-0">Leave Mgmt</p>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6">
            <a href="/shalini_internship/admin/food" class="text-decoration-none text-dark">
                <div class="glass-panel p-4 text-center h-100">
                    <div class="icon-box">
                        <i class="fa-solid fa-utensils fa-2x text-primary"></i>
                    </div>
                    <h3 class="fw-bold m-0 mt-2">Menu</h3>
                    <p class="text-muted mb-0">Food & Mess</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-users fa-2x text-primary"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['total_students'] ?></h3>
                <p class="text-muted mb-0">Total Students</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-building fa-2x text-info"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['total_rooms'] ?></h3>
                <p class="text-muted mb-0">Total Rooms</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-bed fa-2x text-info"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['total_beds'] ?></h3>
                <p class="text-muted mb-0">Total Beds</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-bed-pulse fa-2x text-danger"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['total_vacancy'] ?></h3>
                <p class="text-muted mb-0">Total Vacancy</p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-door-closed fa-2x text-secondary"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['occupied_rooms'] ?></h3>
                <p class="text-muted mb-0">Occupied Rooms</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-door-open fa-2x text-success"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= $stats['available_rooms'] ?></h3>
                <p class="text-muted mb-0">Available Rooms</p>
            </div>
        </div>
        <div class="col-md-3">
            <a href="?url=admin/complaints" class="text-decoration-none">
                <div class="glass-panel p-4 text-center h-100">
                    <div class="icon-box">
                        <i class="fa-solid fa-triangle-exclamation fa-2x text-warning"></i>
                    </div>
                    <h3 class="fw-bold m-0 mt-2 text-dark"><?= $stats['pending_complaints'] ?></h3>
                    <p class="text-muted mb-0">Pending Complaints</p>
                </div>
            </a>
        </div>
        <div class="col-md-3">
            <div class="glass-panel p-4 text-center h-100">
                <div class="icon-box">
                    <i class="fa-solid fa-indian-rupee-sign fa-2x text-success"></i>
                </div>
                <h3 class="fw-bold m-0 mt-2"><?= number_format($stats['revenue_this_month']) ?></h3>
                <p class="text-muted mb-0">Revenue (Monthly)</p>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="row">
        <!-- Chart Area -->
        <div class="col-md-8">
            <div class="glass-panel p-4 h-100">
                <h5 class="fw-bold mb-4">Occupancy Analytics</h5>
                <!-- Chart placeholder -->
                <canvas id="occupancyChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Notifications/Recent Activity -->
        <div class="col-md-4">
            <div class="glass-panel p-4 h-100">
                <h5 class="fw-bold mb-4">Recent Activity</h5>
                <ul class="list-unstyled">
                    <?php if (empty($recent_activity)): ?>
                        <li class="text-muted text-center py-3">No recent activity.</li>
                    <?php else: ?>
                        <?php foreach($recent_activity as $activity): ?>
                            <li class="mb-3 border-bottom border-glass pb-2 hover-bg-light transition-all rounded p-2">
                                <a href="?url=admin/complaints" class="text-decoration-none text-dark d-block">
                                    <p class="m-0 fw-bold">
                                        <i class="fa-solid fa-bell text-warning me-2"></i> New Complaint: <?= htmlspecialchars($activity['category']) ?>
                                    </p>
                                    <p class="m-0 text-muted small text-truncate" style="max-width: 250px;"><?= htmlspecialchars($activity['description']) ?></p>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="text-primary"><?= htmlspecialchars($activity['first_name'] . ' ' . $activity['last_name']) ?> (<?= htmlspecialchars($activity['block'] . '-' . $activity['room_number']) ?>)</small>
                                        <small class="text-muted"><?= date('d M, h:i A', strtotime($activity['created_at'])) ?></small>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
    Chart.register(ChartDataLabels);

    const blockStats = <?= json_encode($block_stats ?? []) ?>;
    
    const labels = Object.keys(blockStats);
    const occupiedData = labels.map(block => blockStats[block].occupied || 0);
    const availableData = labels.map(block => blockStats[block].available || 0);

    const ctx = document.getElementById('occupancyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.map(l => 'Block ' + l),
            datasets: [{
                label: 'Occupied Beds (Students)',
                data: occupiedData,
                backgroundColor: 'rgba(99, 102, 241, 0.5)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 1,
                datalabels: {
                    color: '#4f46e5',
                    anchor: 'end',
                    align: 'top',
                    font: { weight: 'bold' }
                }
            }, {
                label: 'Available Space (Beds)',
                data: availableData,
                backgroundColor: 'rgba(16, 185, 129, 0.5)',
                borderColor: 'rgba(16, 185, 129, 1)',
                borderWidth: 1,
                datalabels: {
                    color: '#10b981',
                    anchor: 'end',
                    align: 'top',
                    font: { weight: 'bold' }
                }
            }]
        },
        options: {
            responsive: true,
            layout: {
                padding: { top: 30 } // give space for labels
            },
            plugins: {
                datalabels: {
                    display: true
                }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
