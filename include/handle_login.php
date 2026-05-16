<?php
require_once 'db_connect.php'; // Includes config.php and starts session

validate_csrf_token();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// --- Input validation ---
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $_SESSION['error_message'] = 'Please enter both username and password.';
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// --- Find user and verify password ---
$conn = get_db_connection();
$sql = "SELECT id, name, password FROM users WHERE name = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    // Log error: $conn->error
    $_SESSION['error_message'] = 'Database error. Please try again later.';
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Initialize $hashed_password with a dummy hash if user not found to prevent timing attacks
$hashed_password = $user ? $user['password'] : '$2y$10$abcdefghijklmnopqrstuvwxyza.abcdefghij'; // Dummy hash

// Verify the password against the retrieved hash (or dummy hash)
if (password_verify($password, $hashed_password)) {
    // If a user was found AND password verified, proceed
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['is_logged_in'] = true;
        unset($_SESSION['csrf_token']); // Consume token on successful login
        header('Location: ../profile.php');
        exit;
    }
}
// For any failure (user not found, incorrect password, or dummy hash comparison)
$_SESSION['error_message'] = 'Invalid username or password.';
header('Location: ' . BASE_URL . 'login.php');
exit;
$stmt->close();
$conn->close();
?>
