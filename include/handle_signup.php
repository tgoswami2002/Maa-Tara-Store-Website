<?php
require_once 'db_connect.php'; // Includes config.php and starts session
validate_csrf_token();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: ../signup.php');
    exit;
}

// --- Input validation ---
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Check for empty fields
if (empty($name) || empty($email) || empty($phone) || empty($password)) {
    $_SESSION['error_message'] = 'Please fill in all required fields.';
    header('Location: ../signup.php');
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error_message'] = 'Invalid email format.';
    header('Location: ../signup.php');
    exit;
}

// Validate password length
if (strlen($password) < 8) {
    $_SESSION['error_message'] = 'Password must be at least 8 characters long.';
    header('Location: ../signup.php');
    exit;
}

// Check if passwords match
if ($password !== $confirm_password) {
    $_SESSION['error_message'] = 'Passwords do not match.';
    header('Location: ../signup.php');
    exit;
}

// --- Check for existing user ---
$conn = get_db_connection();
$sql_check_email = "SELECT id FROM users WHERE email = ?";
$stmt_check_email = $conn->prepare($sql_check_email);
if (!$stmt_check_email) {
    $_SESSION['error_message'] = 'Database error: Could not prepare statement.';
    header('Location: ../signup.php');
    exit;
}

$stmt_check_email->bind_param("s", $email);
$stmt_check_email->execute();
$stmt_check_email->store_result();

if ($stmt_check_email->num_rows > 0) {
    $_SESSION['error_message'] = 'An account with that email or username already exists.';
    $stmt_check_email->close();
    header('Location: ../signup.php');
    exit;
}
$stmt_check_email->close();

// --- Check for existing username ---
$sql_check_name = "SELECT id FROM users WHERE name = ?";
$stmt_check_name = $conn->prepare($sql_check_name);
if (!$stmt_check_name) {
    $_SESSION['error_message'] = 'Database error: Could not prepare statement.';
    header('Location: ../signup.php');
    exit;
}

$stmt_check_name->bind_param("s", $name);
$stmt_check_name->execute();
$stmt_check_name->store_result();

if ($stmt_check_name->num_rows > 0) {
    $_SESSION['error_message'] = 'An account with that email or username already exists.';
    $stmt_check_name->close();
    header('Location: ../signup.php');
    exit;
}
$stmt_check_name->close();


// --- Hash the password ---
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// --- Insert new user into the database ---
$sql_insert = "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
if (!$stmt_insert) {
    $_SESSION['error_message'] = 'Database error: Could not prepare insert statement.';
    header('Location: ../signup.php');
    exit;
}

$stmt_insert->bind_param("ssss", $name, $email, $phone, $hashed_password);

if ($stmt_insert->execute()) {
    // Registration successful
    $_SESSION['success_message'] = 'You have successfully created your account. Your Full Name is your Username.';
    $stmt_insert->close();
    $conn->close();
    header('Location: ../login.php');
    exit;
} else {
    // Log error: $stmt_insert->error
    $_SESSION['error_message'] = 'Registration failed. Please try again later.';
    $stmt_insert->close();
    $conn->close();
    header('Location: ../signup.php');
    exit;
}