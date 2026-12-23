        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <i class="fa-solid fa-building-user fa-2x text-primary"></i>
                <h3>Smart Hostel</h3>
            </div>
            
            <ul class="list-unstyled components">
                <?php if(\App\Helpers\AuthHelper::hasRole('superadmin')): ?>
                    <li class="<?= ($currentPage == 'dashboard') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    </li>

                    <li class="<?= ($currentPage == 'students') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/students"><i class="fa-solid fa-users"></i> Students</a>
                    </li>

                    <li class="<?= ($currentPage == 'attendance') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/attendance"><i class="fa-solid fa-calendar-check"></i> Attendance</a>
                    </li>
                    <li class="<?= ($currentPage == 'leaves') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/leaves"><i class="fa-solid fa-person-walking-arrow-right"></i> Leaves</a>
                    </li>
                    <li class="<?= ($currentPage == 'fees') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/fees"><i class="fa-solid fa-file-invoice-dollar"></i> Fee Mgmt</a>
                    </li>

                    <li class="<?= ($currentPage == 'food') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/food"><i class="fa-solid fa-utensils"></i> Food & Mess</a>
                    </li>

                    <li class="<?= ($currentPage == 'idcards') ? 'active' : '' ?>">
                        <a href="/shalini_internship/admin/idcards"><i class="fa-solid fa-id-card"></i> ID Cards</a>
                    </li>
                <?php endif; ?>

                <?php if(\App\Helpers\AuthHelper::hasRole('warden')): ?>
                    <li class="<?= ($currentPage == 'dashboard') ? 'active' : '' ?>">
                        <a href="/shalini_internship/warden/dashboard"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
                    </li>


                    <li class="<?= ($currentPage == 'leaves') ? 'active' : '' ?>">
                        <a href="/shalini_internship/warden/leaves"><i class="fa-solid fa-person-walking-arrow-right"></i> Leaves</a>
                    </li>
                    <li class="<?= ($currentPage == 'food') ? 'active' : '' ?>">
                        <a href="/shalini_internship/warden/food"><i class="fa-solid fa-utensils"></i> Food & Mess</a>
                    </li>
                <?php endif; ?>

                <?php if(\App\Helpers\AuthHelper::hasRole('student')): ?>
                    <li class="<?= ($currentPage == 'dashboard') ? 'active' : '' ?>">
                        <a href="/shalini_internship/student/dashboard"><i class="fa-solid fa-house-user"></i> My Portal</a>
                    </li>

                    <li class="<?= ($currentPage == 'leaves') ? 'active' : '' ?>">
                        <a href="/shalini_internship/student/leaves"><i class="fa-solid fa-person-walking-arrow-right"></i> Leaves</a>
                    </li>

                    <li class="<?= ($currentPage == 'idcard') ? 'active' : '' ?>">
                        <a href="/shalini_internship/student/idcard"><i class="fa-solid fa-id-card"></i> Digital ID</a>
                    </li>

                <?php endif; ?>

                <li>
                    <a href="/shalini_internship/auth/logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg glass-nav">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-primary-glass">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    
                    <div class="d-flex align-items-center ms-auto">
                        <button class="theme-toggle me-3" id="themeToggle">
                            <i class="fa-solid fa-moon"></i>
                        </button>

                        <?php if(isset($_SESSION['role']) && in_array($_SESSION['role'], ['superadmin', 'warden'])): ?>
                            <?php $role_path = $_SESSION['role'] === 'superadmin' ? 'admin' : 'warden'; ?>
                            <div class="dropdown me-3">
                                <a id="notif-dropdown-toggle" class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--text-primary);">
                                    <i class="fa-solid fa-bell fs-5"></i>
                                    <span id="notif-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="font-size: 0.6rem;">
                                        0
                                        <span class="visually-hidden">unread messages</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end glass-panel border-0 shadow-lg mt-2" style="width: 320px; max-height: 400px; overflow-y: auto; background-color: var(--bg-primary);">
                                    <li><h6 class="dropdown-header fw-bold text-primary border-bottom border-glass pb-2"><i class="fa-solid fa-bell"></i> Notifications</h6></li>
                                    <div id="notif-list">
                                        <li><span class="dropdown-item text-muted small text-center py-3">Loading...</span></li>
                                    </div>
                                    <div id="notif-view-all" class="d-none">
                                        <li><a class="dropdown-item text-center text-primary fw-bold py-2 hover-bg-light" href="/shalini_internship/<?= $role_path ?>/leaves" style="font-size: 0.85rem;">View All Pending Leaves</a></li>
                                    </div>
                                </ul>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const notifBadge = document.getElementById('notif-badge');
                                    const notifList = document.getElementById('notif-list');
                                    const notifViewAll = document.getElementById('notif-view-all');
                                    const notifDropdownToggle = document.getElementById('notif-dropdown-toggle');
                                    const rolePath = '<?= $role_path ?>';
                                    let currentLatestId = 0;
                                    
                                    function fetchNotifications() {
                                        fetch('/shalini_internship/api/getNotifications')
                                            .then(response => response.json())
                                            .then(data => {
                                                if(data.error) return;
                                                
                                                currentLatestId = data.latest_id;
                                                const seenId = parseInt(localStorage.getItem('seen_notif_id')) || 0;
                                                
                                                if (data.count > 0) {
                                                    if (currentLatestId > seenId) {
                                                        notifBadge.textContent = data.count;
                                                        notifBadge.classList.remove('d-none');
                                                    } else {
                                                        notifBadge.classList.add('d-none');
                                                    }
                                                    notifViewAll.classList.remove('d-none');
                                                } else {
                                                    notifBadge.classList.add('d-none');
                                                    notifViewAll.classList.add('d-none');
                                                }
                                                
                                                if (data.leaves.length === 0) {
                                                    notifList.innerHTML = '<li><span class="dropdown-item text-muted small text-center py-3">No new notifications</span></li>';
                                                } else {
                                                    let html = '';
                                                    data.leaves.forEach(leave => {
                                                        const name = escapeHtml(leave.first_name + ' ' + leave.last_name);
                                                        const date = escapeHtml(leave.formatted_date);
                                                        html += `
                                                        <li>
                                                            <a class="dropdown-item py-2 border-bottom border-glass hover-bg-light" href="/shalini_internship/${rolePath}/leaves">
                                                                <div class="d-flex align-items-start gap-2">
                                                                    <div class="mt-1">
                                                                        <i class="fa-solid fa-person-walking-arrow-right text-warning fs-5"></i>
                                                                    </div>
                                                                    <div class="flex-grow-1 min-width-0">
                                                                        <p class="mb-0 text-truncate fw-bold" style="font-size: 0.85rem; line-height: 1.2; color: var(--text-primary);">New Leave Request</p>
                                                                        <small class="text-muted text-truncate d-block" style="font-size: 0.75rem;">${name}</small>
                                                                        <small class="text-primary" style="font-size: 0.7rem;">${date}</small>
                                                                    </div>
                                                                </div>
                                                            </a>
                                                        </li>
                                                        `;
                                                    });
                                                    notifList.innerHTML = html;
                                                }
                                            })
                                            .catch(err => console.error('Error fetching notifications:', err));
                                    }

                                    function escapeHtml(unsafe) {
                                        return (unsafe || '').toString()
                                             .replace(/&/g, "&amp;")
                                             .replace(/</g, "&lt;")
                                             .replace(/>/g, "&gt;")
                                             .replace(/"/g, "&quot;")
                                             .replace(/'/g, "&#039;");
                                    }

                                    fetchNotifications();
                                    setInterval(fetchNotifications, 10000); // Fetch every 10 seconds

                                    if (notifDropdownToggle) {
                                        notifDropdownToggle.addEventListener('click', function() {
                                            if (currentLatestId > 0) {
                                                localStorage.setItem('seen_notif_id', currentLatestId);
                                            }
                                            notifBadge.classList.add('d-none');
                                        });
                                    }
                                });
                            </script>
                        <?php endif; ?>

                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle text-primary text-decoration-none d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown">
                                <?php 
                                $live_room = 'Unallocated';
                                $live_status = 'Present';
                                $student_name = $_SESSION['student_name'] ?? 'Student';
                                
                                if (isset($_SESSION['role']) && $_SESSION['role'] === 'student' && isset($_SESSION['user_id'])) {
                                    require_once __DIR__ . '/../../Config/Database.php';
                                    $db = (new \App\Config\Database())->getConnection();
                                    
                                    // Get live room and name
                                    $stmt = $db->prepare("SELECT s.id as student_id, s.first_name, s.last_name, r.block, r.room_number FROM students s LEFT JOIN rooms r ON s.room_id = r.id WHERE s.user_id = :uid LIMIT 1");
                                    $stmt->execute([':uid' => $_SESSION['user_id']]);
                                    $stu = $stmt->fetch(\PDO::FETCH_ASSOC);
                                    
                                    if ($stu) {
                                        $live_room = $stu['room_number'] ? $stu['block'] . '-' . $stu['room_number'] : 'Unallocated';
                                        $student_name = $stu['first_name'] . ' ' . $stu['last_name'];
                                        
                                        // Get live attendance from new attendance table
                                        $stmt2 = $db->prepare("SELECT status FROM attendance WHERE student_id = :sid AND date = CURRENT_DATE");
                                        $stmt2->execute([':sid' => $stu['student_id']]);
                                        $att = $stmt2->fetch(\PDO::FETCH_ASSOC);
                                        if ($att && $att['status'] === 'Absent') {
                                            $live_status = 'Absent';
                                        }
                                    }
                                }
                                ?>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
                                    <div class="text-end me-3 d-none d-md-block">
                                        <h6 class="m-0 fw-bold text-body"><?= htmlspecialchars($student_name) ?></h6>
                                        <small class="text-muted d-block" style="line-height: 1;">Room: <?= htmlspecialchars($live_room) ?></small>
                                        <?php if($live_status === 'Present'): ?>
                                            <span class="badge bg-success mt-1" style="font-size: 0.65em;">Present</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger mt-1" style="font-size: 0.65em;">Absent</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php
                                        $sidebar_photo_src = $_SESSION['photo'] ?? 'default_avatar.png';
                                        if (!filter_var($sidebar_photo_src, FILTER_VALIDATE_URL)) {
                                            $sidebar_photo_src = '/shalini_internship/public/assets/uploads/' . $sidebar_photo_src;
                                        }
                                    ?>
                                    <img src="<?= htmlspecialchars($sidebar_photo_src) ?>" alt="Profile" class="rounded-circle border border-2 border-primary shadow-sm" width="45" height="45" style="object-fit: cover;">
                                <?php else: ?>
                                    <span class="fw-bold me-2"><?= htmlspecialchars(ucfirst($_SESSION['role'] ?? 'User')) ?></span>
                                    <i class="fa-solid fa-circle-user fa-2x"></i>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end glass-panel border-0 mt-2">
                                <li><a class="dropdown-item" href="#"><i class="fa-regular fa-user"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/shalini_internship/auth/logout"><i class="fa-solid fa-power-off"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
