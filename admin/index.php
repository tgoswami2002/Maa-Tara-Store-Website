<?php
require_once '../include/config.php';

// If admin is already logged in, redirect to the dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$page_title = 'Admin Login - Maa Tara Store';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Custom CSS (Main site's styles, including theming) -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../assets/css/animations.css">
    <link rel="stylesheet" href="../assets/css/light-mode.css" media="(prefers-color-scheme: light)">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            /* Use main theme background color */
            background-color: var(--bg-color);
            /* Use main theme text color */
            color: var(--text-color);
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 15px;
            /* Use surface background for card */
            background-color: var(--surface-bg);
            /* Adjust shadow for theme */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        /* Dark mode specific shadow for login-card */
        body.dark-mode .login-card {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        }
        .login-card .card-header {
            /* Use primary color for header */
            background-color: var(--primary-color);
            color: var(--clr-light-a0); /* White text */
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            position: relative; /* For positioning the toggle button */
        }
        .login-card .card-header h2 {
            margin: 0;
            font-size: 1.8rem;
            color: var(--clr-light-a0); /* White text */
            display: inline-block; /* To align with button */
        }
        /* Position theme toggle button inside card header */
        .login-card .card-header #theme-toggle-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 36px;
            height: 36px;
            font-size: 1rem;
        }
        .login-card .card-body .form-label {
            color: var(--text-color);
        }
        .login-card .card-body .form-control {
            background-color: var(--surface-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }
        .login-card .card-body .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(var(--primary-color-rgb), 0.25);
        }
        .login-card .alert-danger {
            background-color: var(--error-color);
            border-color: var(--error-color);
            color: var(--clr-light-a0);
        }
        .login-card .card-footer {
            background-color: var(--surface-bg);
            border-top: 1px solid var(--border-color);
        }
        .login-card .card-footer a {
            color: var(--text-color) !important; /* Ensure text color is theme-aware */
        }
        .login-card .card-footer a:hover {
            color: var(--primary-color) !important;
        }
    </style>
</head>
<body class="dark-mode anim-auth-bg light-enhance">

<div class="login-card anim-auth-card light-card">
    <div class="card-header">
        <h2><i class="fas fa-user-shield"></i> Admin Panel</h2>
        <!-- Theme Toggle Button -->
        <button id="theme-toggle-btn" class="btn btn-outline-light p-0">
            <i class="fas fa-sun"></i>
            <i class="fas fa-moon d-none"></i>
        </button>
    </div>
    <div class="card-body p-4">
        
        <?php
        // Display feedback messages from session
        if (isset($_SESSION['admin_error'])) {
            echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['admin_error']) . '</div>';
            unset($_SESSION['admin_error']);
        }
        ?>

        <form action="auth.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control anim-auth-input" id="username" name="username" required autofocus>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="password-wrapper">
                    <input type="password" class="form-control anim-auth-input" id="password" name="password" required>
                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                </div>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg anim-auth-btn">Login</button>
            </div>
        </form>
    </div>
    <div class="card-footer text-center py-3">
        <a href="<?php echo BASE_URL; ?>" class="text-muted small"><i class="fas fa-home"></i> Back to Main Site</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS (Main site's scripts, including theme toggle) -->
<script src="../assets/js/script.js"></script>
<script src="../assets/js/gsap_animations.js" defer></script>
</body>
</html>