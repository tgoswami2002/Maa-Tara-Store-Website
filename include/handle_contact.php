<?php
header('Content-Type: application/json');
require_once 'db_connect.php'; // Includes config.php
validate_csrf_token();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// --- Input validation and sanitization ---
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($phone) || empty($subject) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

$full_message = "Subject: " . $subject . "\n\n" . $message;

// --- Database Insertion ---
$conn = get_db_connection();
$sql = "INSERT INTO inquiries (name, email, phone, message, status) VALUES (?, ?, ?, ?, 'Pending')";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    // Log error: $conn->error
    echo json_encode(['success' => false, 'message' => 'Database error. Could not prepare statement.']);
    exit;
}

$stmt->bind_param("ssss", $name, $email, $phone, $full_message);

if ($stmt->execute()) {
    $inquiry_id = $stmt->insert_id;
    $stmt->close();

    // --- Email Notification Simulation ---
    // In a real application, you would use a library like PHPMailer to send an email.
    $to = ADMIN_EMAIL;
    $email_subject = "New Contact Inquiry (#{$inquiry_id}) from {$name}";
    $email_body = "You have received a new inquiry from your website contact form.\n\n";
    $email_body .= "--------------------------------------------------\n";
    $email_body .= "Name: {$name}\n";
    $email_body .= "Email: {$email}\n";
    $email_body .= "Phone: {$phone}\n";
    $email_body .= "Subject: {$subject}\n";
    $email_body .= "Message:\n{$message}\n";
    $email_body .= "--------------------------------------------------\n\n";
    $email_body .= "You can view this inquiry in your admin dashboard.";
    
    $headers = "From: " . SITE_NAME . " <" . SITE_EMAIL . ">\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // The mail() function is often disabled on local servers.
    // We will simulate the success and log the email content instead.
    $mail_sent = @mail($to, $email_subject, $email_body, $headers);
    
    // Log the email for debugging purposes
    $log_message = "--- EMAIL SIMULATION ---\n" .
                   "To: " . $to . "\n" .
                   "Subject: " . $email_subject . "\n" .
                   "Body: " . $email_body . "\n" .
                   "Headers: " . $headers . "\n" .
                   "Mail Sent Status: " . ($mail_sent ? 'Success' : 'Failed') . "\n" .
                   "------------------------\n";
    
    // In a real app, use error_log() to write to a dedicated log file
    // For this example, we'll just confirm it worked.
    
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! We will get back to you shortly.'
    ]);

} else {
    // Log error: $stmt->error
    echo json_encode(['success' => false, 'message' => 'Database error. Could not save your inquiry.']);
}

exit;
?>
