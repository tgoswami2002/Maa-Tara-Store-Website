<?php
// PHP 8+
//
// **DATABASE CONFIGURATION**
// Load database configuration from .env file
$env_path = __DIR__ . '/../.env';
if (!file_exists($env_path)) {
    die('Error: .env file not found at ' . htmlspecialchars($env_path));
}
$env = parse_ini_file($env_path);
define('DB_SERVER', $env['DB_SERVER']);
define('DB_USERNAME', $env['DB_USERNAME']);
define('DB_PASSWORD', $env['DB_PASSWORD']);
define('DB_NAME', $env['DB_NAME']);

// **SITE CONFIGURATION**
// Site Name
define('SITE_NAME', 'Maa Tara Store');

// Base URL of the website. 
// Example: http://localhost/maa-tara-store/
// Don't forget the trailing slash!
define('BASE_URL', 'http://localhost:8080/Maa-Tara-Store/');
// die('Debugging BASE_URL: ' . BASE_URL);
// **SECURITY**
// Modern password hashing functions (e.g., password_hash) automatically generate and manage salts.

// **EMAIL CONFIGURATION**
// Email address for sending notifications from the site
define('SITE_EMAIL', 'bhattacharyaankush4@gmail.com');
// Email address to receive inquiry notifications
define('ADMIN_EMAIL', 'bhattacharyaankush4@gmail.com');

// **UPLOADS CONFIGURATION**
// Directory for uploading product and gallery images.
define('UPLOADS_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// **Social Media & Contact**
define('WHATSAPP_NUMBER', '918617868274'); // Full number with country code
define('CONTACT_PHONE', '918617868274');

// **ERROR REPORTING**
// Set to 1 for development, 0 for production (IMPORTANT: Disable in production for security)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Start the session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'csrf.php';
