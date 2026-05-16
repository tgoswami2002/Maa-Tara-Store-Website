<?php
require_once 'config.php';
require_once 'db_connect.php';
validate_csrf_token();

// --- Authentication Check ---
if (!isset($_SESSION['user_id'])) {
    // If not logged in, no action can be taken
    $_SESSION['error_message'] = "You must be logged in to update your profile.";
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

// --- Allow only POST requests ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'profile.php');
    exit;
}

$conn = get_db_connection();
$user_id = $_SESSION['user_id'];

// --- Get form data ---
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_new_password = $_POST['confirm_new_password'] ?? '';

// --- Basic Validation ---
if (empty($name) || empty($email) || empty($phone)) {
    $_SESSION['error_message'] = 'Name, Email, and Phone cannot be empty.';
    header('Location: ' . BASE_URL . 'edit-profile.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = 'Invalid email format.';
    header('Location: ' . BASE_URL . 'edit-profile.php');
    exit;
}

// --- Fetch current user data for comparison ---
$conn_fetch = get_db_connection();
$stmt = $conn_fetch->prepare("SELECT email, password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$current_user = $stmt->get_result()->fetch_assoc();
$stmt->close();

$update_clauses = [];
$params = [];
$types = '';

// --- Check if personal details have changed ---
if ($name !== $_SESSION['user_name']) {
    $update_clauses[] = "name = ?";
    $params[] = $name;
    $types .= 's';
    $_SESSION['user_name'] = $name; // Update session
}
if ($phone !== $current_user['phone']) { // Assuming phone is not in session
    $update_clauses[] = "phone = ?";
    $params[] = $phone;
    $types .= 's';
}

// --- Check for Email or Password Change ---
$is_email_changed = ($email !== $current_user['email']);
$is_password_changed = !empty($new_password);

if ($is_email_changed || $is_password_changed) {
    // 1. Current password must be provided for these sensitive changes
    if (empty($current_password)) {
        $_SESSION['error_message'] = 'Please provide your current password to change your email or password.';
        header('Location: ' . BASE_URL . 'edit-profile.php');
        exit;
    }

    // 2. Verify current password
    if (!password_verify($current_password, $current_user['password'])) {
        $_SESSION['error_message'] = 'The current password you entered is incorrect.';
        header('Location: ' . BASE_URL . 'edit-profile.php');
        exit;
    }

    // 3. Handle email change
    if ($is_email_changed) {
        // Check if the new email is already in use
        $stmt_check_email = $conn_fetch->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt_check_email->bind_param("si", $email, $user_id);
        $stmt_check_email->execute();
        if ($stmt_check_email->get_result()->num_rows > 0) {
            $_SESSION['error_message'] = 'That email address is already in use or unavailable.';
            header('Location: ' . BASE_URL . 'edit-profile.php');
            exit;
        }
        $stmt_check_email->close();

        $update_clauses[] = "email = ?";
        $params[] = $email;
        $types .= 's';
    }

    // 4. Handle password change
    if ($is_password_changed) {
        if ($new_password !== $confirm_new_password) {
            $_SESSION['error_message'] = 'The new passwords do not match.';
            header('Location: ' . BASE_URL . 'edit-profile.php');
            exit;
        }
        if (strlen($new_password) < 6) {
            $_SESSION['error_message'] = 'Password must be at least 6 characters long.';
            header('Location: ' . BASE_URL . 'edit-profile.php');
            exit;
        }
        
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $update_clauses[] = "password = ?";
        $params[] = $hashed_password;
        $types .= 's';
    }
}

// --- Execute the Update Query ---
if (empty($update_clauses)) {
    // No changes were made
    $_SESSION['success_message'] = 'No changes were detected.';
    header('Location: ' . BASE_URL . 'edit-profile.php');
    exit;
}

$sql = "UPDATE users SET " . implode(', ', $update_clauses) . " WHERE id = ?";
$types .= 'i';
$params[] = $user_id;

$stmt_update = $conn_fetch->prepare($sql);
$stmt_update->bind_param($types, ...$params);

if ($stmt_update->execute()) {
    $_SESSION['success_message'] = 'Your profile has been updated successfully!';
} else {
    $_SESSION['error_message'] = 'An error occurred while updating your profile. Please try again.';
}

$stmt_update->close();
$conn_fetch->close(); // Close the connection
header('Location: ' . BASE_URL . 'edit-profile.php');
exit;
?>
