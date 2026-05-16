<?php
header('Content-Type: application/json');
require_once 'db_connect.php'; // Includes config.php and starts session
validate_csrf_token();

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

// --- Input validation and sanitization ---
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($phone)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in your name, email, and phone number.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid email address.']);
    exit;
}

// Check if the inquiry cart is empty
if (empty($_SESSION['inquiry_cart'])) {
    echo json_encode(['success' => false, 'message' => 'Your inquiry cart is empty. Please add some products before submitting.']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = filter_var($email, FILTER_SANITIZE_EMAIL);
$phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

$conn = get_db_connection();

// --- Insert Inquiry into 'inquiries' table ---
$sql_inquiry = "INSERT INTO inquiries (user_id, name, email, phone, message, status) VALUES (?, ?, ?, ?, ?, 'Pending')";
$stmt_inquiry = $conn->prepare($sql_inquiry);

if (!$stmt_inquiry) {
    // Log error: $conn->error
    echo json_encode(['success' => false, 'message' => 'Database error: Could not prepare inquiry statement.']);
    exit;
}

$stmt_inquiry->bind_param("issss", $user_id, $name, $email, $phone, $message);

if ($stmt_inquiry->execute()) {
    $inquiry_id = $stmt_inquiry->insert_id;
    $stmt_inquiry->close();

    // --- Insert Inquiry Items into 'inquiry_items' table ---
    $sql_items = "INSERT INTO inquiry_items (inquiry_id, product_id, quantity) VALUES (?, ?, ?)";
    $stmt_items = $conn->prepare($sql_items);

    if (!$stmt_items) {
        // Log error: $conn->error
        // Optionally, delete the parent inquiry here
        echo json_encode(['success' => false, 'message' => 'Database error: Could not prepare inquiry items statement.']);
        exit;
    }

    foreach ($_SESSION['inquiry_cart'] as $product_id => $item) {
        $qty = $item['quantity'];
        $stmt_items->bind_param("iii", $inquiry_id, $product_id, $qty);
        $stmt_items->execute();
    }
    $stmt_items->close();

    // --- Email Notification Simulation ---
    // In a real application, you would use a library like PHPMailer.
    $to = ADMIN_EMAIL;
    $email_subject = "New Product Inquiry (#{$inquiry_id}) from {$name}";
    $email_body = "You have received a new product inquiry from your website.\n\n";
    $email_body .= "--------------------------------------------------\n";
    $email_body .= "Inquiry ID: {$inquiry_id}\n";
    $email_body .= "Customer Name: {$name}\n";
    $email_body .= "Customer Email: {$email}\n";
    $email_body .= "Customer Phone: {$phone}\n";
    if (!empty($message)) {
        $email_body .= "Additional Message:\n{$message}\n";
    }
    $email_body .= "--------------------------------------------------\n";
    $email_body .= "Products Inquired About:\n";

    // Fetch product names for email
    $product_ids = array_keys($_SESSION['inquiry_cart']);
    if (!empty($product_ids)) {
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $stmt_products = $conn->prepare("SELECT id, name FROM products WHERE id IN ($placeholders)");
        $stmt_products->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
        $stmt_products->execute();
        $product_names_res = $stmt_products->get_result();
        $product_names = [];
        while($row = $product_names_res->fetch_assoc()) {
            $product_names[$row['id']] = $row['name'];
        }
        $stmt_products->close();
        foreach ($_SESSION['inquiry_cart'] as $product_id => $item) {
            $product_name = $product_names[$product_id] ?? 'Unknown Product';
            $email_body .= "- {$product_name} (Qty: {$item['quantity']})\n";
        }
    }

    // --- Clear the inquiry cart from session ---
    unset($_SESSION['inquiry_cart']);
    
    $email_body .= "--------------------------------------------------\n\n";
    $email_body .= "You can view this inquiry and manage its status in your admin dashboard.\n";
    $email_body .= "Admin Panel Link: " . BASE_URL . "admin/manage_inquiries.php?action=view_one&id=" . $inquiry_id;
    
    $headers = "From: " . SITE_NAME . " <" . SITE_EMAIL . ">\r\n";
    $headers .= "Reply-To: {$email}\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    @mail($to, $email_subject, $email_body, $headers); // Attempt to send email

    echo json_encode([
        'success' => true, 
        'message' => 'Your inquiry has been submitted successfully! We will get back to you shortly.',
        'inquiry_id' => $inquiry_id
    ]);

} else {
    // Log error: $stmt_inquiry->error
    echo json_encode(['success' => false, 'message' => 'Database error: Could not save your inquiry.']);
}

exit;
$conn->close();
