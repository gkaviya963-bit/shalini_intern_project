<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Hostel Management System</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/shalini_internship/public/assets/css/style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card glass-panel p-5">
            <div class="text-center mb-4">
                <i class="fa-solid fa-building-user fa-3x text-white mb-3"></i>
                <h2 class="text-white fw-bold">Smart Hostel</h2>
                <p class="text-white-50">Welcome back! Please login to your account.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if (isset($available_rooms_count)): ?>
                <div class="alert alert-info border-0 text-center" style="background: rgba(13, 110, 253, 0.1); color: #fff;">
                    <strong><i class="fa-solid fa-door-open me-2"></i> Rooms Available: <?= $available_rooms_count ?></strong>
                    <p class="mb-0 small">Hurry up! Book your stay now.</p>
                </div>
            <?php endif; ?>

            <form action="/shalini_internship/auth/login" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                
                <div class="mb-3">
                    <label for="username" class="form-label text-white">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-glass text-white"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control glass-input" id="username" name="username" placeholder="Enter username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label text-white">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-glass text-white"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control glass-input" id="password" name="password" placeholder="Enter password" required>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary-glass">Login to Dashboard <i class="fa-solid fa-arrow-right ms-2"></i></button>
                </div>
                
                <div class="text-center text-white-50 small mt-4">
                    <p>Demo credentials:</p>
                    <p class="mb-0">Admin: admin / password123</p>
                    <p class="mb-0">Student: student1 / password123</p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
