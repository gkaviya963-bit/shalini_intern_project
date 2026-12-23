<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0"><i class="fa-solid fa-utensils text-primary me-2"></i> Food & Mess Details</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert"><i class="fa-solid fa-circle-exclamation me-2"></i><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" role="alert"><i class="fa-solid fa-circle-check me-2"></i><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Mess Details & Pricing -->
        <div class="col-md-4">
            <div class="glass-panel p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 p-3 opacity-25">
                    <i class="fa-solid fa-bowl-food fa-4x text-primary"></i>
                </div>
                <h5 class="fw-bold mb-4 border-bottom border-glass pb-2">Mess Information</h5>
                

                <h6 class="text-primary fw-bold mb-3"><i class="fa-solid fa-clock me-2"></i> Mess Timings</h6>
                <ul class="list-group list-group-flush" style="background: transparent;">
                    <li class="list-group-item bg-transparent border-glass px-0 d-flex justify-content-between">
                        <span class="fw-bold text-muted">Breakfast</span>
                        <span>07:30 AM - 09:00 AM</span>
                    </li>
                    <li class="list-group-item bg-transparent border-glass px-0 d-flex justify-content-between">
                        <span class="fw-bold text-muted">Lunch</span>
                        <span>12:30 PM - 02:00 PM</span>
                    </li>
                    <li class="list-group-item bg-transparent border-glass px-0 d-flex justify-content-between">
                        <span class="fw-bold text-muted">Evening Snacks</span>
                        <span>05:00 PM - 06:00 PM</span>
                    </li>
                    <li class="list-group-item bg-transparent border-glass px-0 d-flex justify-content-between border-0">
                        <span class="fw-bold text-muted">Dinner</span>
                        <span>07:30 PM - 09:00 PM</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Weekly Menu -->
        <div class="col-md-8">
            <div class="glass-panel p-4 h-100">
                <h5 class="fw-bold mb-4 border-bottom border-glass pb-2">Weekly Food Menu</h5>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center" style="border-color: var(--border-glass);">
                        <thead class="bg-primary bg-opacity-10 text-primary">
                            <tr>
                                <th>Day</th>
                                <th>Breakfast</th>
                                <th>Lunch</th>
                                <th>Dinner</th>
                            </tr>
                        </thead>
                        <tbody style="color: var(--text-primary);">
                            <?php
                            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                            foreach ($days as $day):
                                $b = $menuData['schedule'][$day]['breakfast'] ?? '';
                                $l = $menuData['schedule'][$day]['lunch'] ?? '';
                                $d = $menuData['schedule'][$day]['dinner'] ?? '';
                                $dayClass = '';
                                if ($day === 'Saturday') $dayClass = 'text-warning';
                                if ($day === 'Sunday') $dayClass = 'text-danger';
                            ?>
                            <tr>
                                <td class="fw-bold bg-light bg-opacity-10 <?= $dayClass ?>"><?= $day ?></td>
                                <td><?= htmlspecialchars($b) ?></td>
                                <td><?= htmlspecialchars($l) ?></td>
                                <td><?= htmlspecialchars($d) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Food Complaint Section -->
        <div class="col-12 mt-4">
            <div class="glass-panel p-4" style="border-left: 4px solid var(--bs-warning);">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h5 class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i> Is the food not good? Report an issue.</h5>
                        <p class="text-muted mb-md-0">We value your feedback. If you find any issues with food quality, hygiene, or taste, please lodge a complaint immediately so the Warden and Management can take action.</p>
                    </div>
                    <div class="col-md-5">
                        <form action="/shalini_internship/student/food" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                            <div class="input-group">
                                <textarea name="description" class="form-control glass-input" rows="2" placeholder="Describe the issue (e.g. Rice was undercooked today...)" required></textarea>
                                <button type="submit" class="btn btn-warning text-dark fw-bold px-4">Submit Complaint</button>
                            </div>
                        </form>
                    </div>
                </div>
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
