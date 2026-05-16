<?php
// Ensure session is started, typically done in db_connect.php or admin_header.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if the logged-in admin has the required role.
 *
 * @param string $required_role The minimum role required ('admin' or 'manager').
 * @return bool True if the admin has the required role, false otherwise.
 */
function has_permission(string $required_role): bool {
    if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
        return false; // Not logged in
    }

    $admin_role = $_SESSION['admin_role'] ?? 'guest'; // Default to 'guest' if role not set

    // Define role hierarchy: admin > manager > guest
    $roles = ['guest' => 0, 'manager' => 1, 'admin' => 2];

    return ($roles[$admin_role] ?? 0) >= ($roles[$required_role] ?? 0);
}

/**
 * Redirects to an unauthorized page or dashboard if the admin does not have the required role.
 *
 * @param string $required_role The minimum role required ('admin' or 'manager').
 * @param string $redirect_url The URL to redirect to if authorization fails.
 */
function redirect_unless_authorized(string $required_role, string $redirect_url = 'index.php') {
    if (!has_permission($required_role)) {
        $_SESSION['admin_error'] = "You do not have sufficient permissions to access this page or perform this action.";
        header("Location: {$redirect_url}");
        exit;
    }
}

/**
 * Checks if the logged-in admin is specifically an 'admin'.
 *
 * @return bool True if the admin is an 'admin', false otherwise.
 */
function is_admin(): bool {
    return has_permission('admin');
}

/**
 * Checks if the logged-in admin is specifically a 'manager' or higher.
 *
 * @return bool True if the admin is a 'manager' or 'admin', false otherwise.
 */
function is_manager_or_higher(): bool {
    return has_permission('manager');
}

/**
 * Checks if the logged-in admin is specifically a 'manager'.
 *
 * @return bool True if the admin is a 'manager', false otherwise.
 */
function is_manager(): bool {
    return (isset($_SESSION['admin_role']) && $_SESSION['admin_role'] === 'manager');
}
