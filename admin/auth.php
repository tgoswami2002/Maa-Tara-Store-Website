<?php
require_once '../include/db_connect.php'; // Includes config.php and starts session
validate_csrf_token();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['admin_error'] = 'Invalid request method.';
    header('Location: index.php');
    exit;
}

// --- Input validation ---
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['admin_error'] = 'Please enter both username and password.';
    header('Location: index.php');
    exit;
}

// --- Find admin and verify password ---
$conn = get_db_connection();
$sql = "SELECT id, username, password, role FROM admins WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    // Log error: $conn->error
    $_SESSION['admin_error'] = 'Database error. Please try again later.';
    header('Location: index.php');
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Initialize $hashed_password with a dummy hash if admin not found to prevent timing attacks
$hashed_password = $admin ? $admin['password'] : '$2y$10$abcdefghijklmnopqrstuvwxyza.abcdefghij'; // Dummy hash

// Verify the password against the retrieved hash (or dummy hash)
if (password_verify($password, $hashed_password)) {
    // If an admin was found AND password verified, proceed
    if ($admin) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_role'] = $admin['role']; // Store the user's role
        $_SESSION['is_admin_logged_in'] = true;
        
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        
        // Redirect to the admin dashboard
        header('Location: dashboard.php');
        exit;
    }
}
// For any failure (admin not found, incorrect password, or dummy hash comparison)
$_SESSION['admin_error'] = 'Invalid username or password.';
header('Location: index.php');
exit;
$stmt->close();
$conn->close();
?>
