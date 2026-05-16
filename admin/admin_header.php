<?php
require_once '../include/config.php';
require_once '../include/permission_middleware.php';

// --- Admin Authentication Check ---
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['admin_error'] = "You must be logged in to access the admin panel.";
    header('Location: index.php');
    exit;
}

// Redirect if not at least a manager
redirect_unless_authorized('manager', 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(isset($page_title) ? $page_title : 'Admin Dashboard'); ?> | Maa Tara Store</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <!-- Custom CSS (Main site's styles, including theming) -->
    <link rel="stylesheet" href="../assets/css/style.css?v=<?php echo time(); ?>">

    <!-- Custom Admin CSS -->
    <style>
        /* Admin :root block removed as global theme variables are in main style.css */
        body {
            display: flex;
            /* Use main theme background color */
            background-color: var(--bg-color);
            /* Ensure text color is set for admin panel body */
            color: var(--text-color);
        }
        #sidebar {
            width: 250px;
            /* Use header/footer background for sidebar to match main site's dark mode distinction */
            background: var(--header-footer-bg);
            /* Use header text color for sidebar text */
            color: var(--header-text-color);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            /* Use a very dark color for header to distinguish */
            background: var(--clr-dark-a0);
            text-align: center;
        }
        #sidebar .sidebar-header h3 {
            /* Use light color for heading */
            color: var(--clr-light-a0);
            margin: 0;
            font-size: 1.5rem;
        }
        #sidebar ul.components {
            padding: 20px 0;
            /* Use a border color that works in both themes */
            border-bottom: 1px solid var(--border-color);
        }
        #sidebar ul p {
            /* Use header text color for paragraph text */
            color: var(--header-text-color);
            padding: 10px;
        }
        #sidebar ul li a {
            padding: 10px 20px;
            font-size: 1.1em;
            display: block;
            /* Use main text color for links, but adjust for sidebar's dark background */
            color: var(--header-nav-link-color); /* Lighter muted white */
            text-decoration: none;
            transition: 0.2s;
        }
        #sidebar ul li a:hover {
            /* Use primary color for hover background */
            color: var(--clr-light-a0); /* White text on hover */
            background: var(--primary-color);
        }
        #sidebar ul li.active > a, a[aria-expanded="true"] {
            /* Active link color matches primary and white text */
            color: var(--clr-light-a0);
            background: var(--primary-color);
        }
        #content {
            width: calc(100% - 250px);
            padding: 0;
            min-height: 100vh;
            transition: all 0.3s;
            margin-left: 250px;
        }
        /* Admin navbar within content area */
        #content .navbar {
            padding: 15px 30px;
            /* Use surface background for admin navbar */
            background: var(--surface-bg);
            /* Use border color for shadow for consistency with main site */
            box-shadow: 0 2px 4px var(--border-color);
        }
        /* Ensure navbar text is visible on surface-bg */
        #content .navbar-brand, #content .navbar-text {
            color: var(--text-color);
        }
        .main-content {
            padding: 30px;
        }
    </style>
</head>
<body>

<div id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-store"></i> Maa Tara Store</h3>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
            <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_products.php' ? 'active' : ''; ?>">
            <a href="manage_products.php"><i class="fas fa-box-open"></i> Products</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_inquiries.php' ? 'active' : ''; ?>">
            <a href="manage_inquiries.php"><i class="fas fa-envelope-open-text"></i> Inquiries</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_gallery.php' ? 'active' : ''; ?>">
            <a href="manage_gallery.php"><i class="fas fa-images"></i> Gallery</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'active' : ''; ?>">
            <a href="manage_users.php"><i class="fas fa-users"></i> Customers</a>
        </li>
        <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'site_settings.php' ? 'active' : ''; ?>">
            <a href="site_settings.php"><i class="fas fa-cog"></i> Site Settings</a>
        </li>
    </ul>

    <ul class="list-unstyled CTAs">
        <li><a href="../index.php" class="article" target="_blank"><i class="fas fa-external-link-alt"></i> View Live Site</a></li>
        <li><a href="../logout.php" class="download"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div id="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <?php echo (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'manager') ? 'Manager Panel' : 'Admin Panel'; ?>
            </span>
            <div class="d-flex align-items-center">
                 <span class="navbar-text me-3"> <!-- Added me-3 for spacing -->
                    Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_username'] ?? ''); ?></strong>
                </span>
                <!-- Theme Toggle Button -->
                <button id="theme-toggle-btn" class="btn btn-outline-primary p-0">
                    <i class="fas fa-sun"></i>
                    <i class="fas fa-moon d-none"></i>
                </button>
            </div>
        </div>
    </nav>
    <div class="main-content">
        <!-- Page content starts here -->