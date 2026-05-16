<?php
require_once '../include/db_connect.php';
require_once '../include/permission_middleware.php'; // Include permission middleware
validate_csrf_token();

// Only allow 'admin' role to access this script
redirect_unless_authorized('admin', 'site_settings.php');

// --- Admin Authentication Check ---
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['admin_error'] = "You are not authorized to perform this action.";
    header('Location: ' . BASE_URL . 'login.php'); // Redirect to user login if not admin
    exit;
}

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: site_settings.php');
    exit;
}

$conn = get_db_connection();
$success = true;
$error_messages = [];

// Define expected settings and their default values (especially for checkboxes)
$expected_settings = [
    'site_title',
    'site_description',
    'contact_email',
    'contact_phone',
    'contact_whatsapp',
    'address',
    'google_map_url'
];

foreach ($expected_settings as $key) {
    $value = $_POST[$key] ?? '';

    // Sanitize input
    $value = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');

    // Check if setting already exists
    $stmt_check = $conn->prepare("SELECT COUNT(*) FROM site_settings WHERE setting_key = ?");
    $stmt_check->bind_param("s", $key);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        // Update existing setting
        $stmt_update = $conn->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = ?");
        $stmt_update->bind_param("ss", $value, $key);
        if (!$stmt_update->execute()) {
            $success = false;
            $error_messages[] = "Error updating {$key}: " . $stmt_update->error;
        }
        $stmt_update->close();
    } else {
        // Insert new setting
        $stmt_insert = $conn->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?)");
        $stmt_insert->bind_param("ss", $key, $value);
        if (!$stmt_insert->execute()) {
            $success = false;
            $error_messages[] = "Error inserting {$key}: " . $stmt_insert->error;
        }
        $stmt_insert->close();
    }
}

if ($success) {
    $_SESSION['success_message'] = 'Site settings updated successfully!';
} else {
    $_SESSION['error_message'] = 'Errors occurred while updating settings: ' . implode(', ', $error_messages);
}

header('Location: site_settings.php');
exit;
$conn->close();
?>
