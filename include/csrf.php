<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token() {
    $post_token = $_POST['csrf_token'] ?? 'NOT_SET_IN_POST';
    $session_token = $_SESSION['csrf_token'] ?? 'NOT_SET_IN_SESSION';

    if (!isset($_POST['csrf_token']) || !hash_equals($session_token, $post_token)) {
        // Log details about the mismatch
        error_log("CSRF Mismatch Detected:");
        error_log("POST Token: " . $post_token);
        error_log("SESSION Token: " . $session_token);
        die('Invalid CSRF token: Mismatch detected. POST: ' . htmlspecialchars($post_token) . ' SESSION: ' . htmlspecialchars($session_token));
    }
    // Token is valid. We do NOT unset it here. Responsibility is moved to the calling script after a successful action.
}
?>