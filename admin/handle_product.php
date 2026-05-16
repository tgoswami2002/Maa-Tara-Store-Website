<?php
require_once '../include/db_connect.php';
require_once '../include/permission_middleware.php'; // Include permission middleware
validate_csrf_token();

// Only allow 'admin' role to access this script
redirect_unless_authorized('admin', 'manage_products.php');

// --- Admin Authentication Check ---
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['error_message'] = "You are not authorized to perform this action.";
    header('Location: ' . BASE_URL . 'login.php'); // Redirect to user login if not admin
    exit;
}

// Allow only POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = 'Invalid request method.';
    header('Location: manage_products.php');
    exit;
}

// --- Get Form Data ---
$action = $_POST['action'] ?? null;
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');
$price_range = trim($_POST['price_range'] ?? '');
$image = $_FILES['image'] ?? null;

// --- Validation ---
if (empty($name) || empty($description) || empty($category)) {
    $_SESSION['error_message'] = 'Name, Description, and Category are required fields.';
    header("Location: edit_product.php?action=$action&id=$id");
    exit;
}

$conn = get_db_connection();
$image_path_for_db = null;

// --- Image Upload Handling ---
if ($image && $image['error'] == UPLOAD_ERR_OK) {
    // Basic validation
    if ($image['size'] > MAX_FILE_SIZE) {
        $_SESSION['error_message'] = 'File is too large. Maximum size is 5MB.';
        header("Location: edit_product.php?action=$action&id=$id");
        exit;
    }
    if (!in_array($image['type'], ALLOWED_IMAGE_TYPES)) {
        $_SESSION['error_message'] = 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.';
        header("Location: edit_product.php?action=$action&id=$id");
        exit;
    }

    // Create a unique filename
    $clean_filename = preg_replace('/[^A-Za-z0-9\._-]/', '', basename($image['name']));
    $file_extension = pathinfo($clean_filename, PATHINFO_EXTENSION);
    $unique_filename = uniqid('product_', true) . '.' . $file_extension;
    $upload_dir = '../uploads/products/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $destination = $upload_dir . $unique_filename;

    // Move the file
    if (move_uploaded_file($image['tmp_name'], $destination)) {
        $image_path_for_db = 'uploads/products/' . $unique_filename;
    } else {
        $_SESSION['error_message'] = 'Failed to upload image.';
        header("Location: edit_product.php?action=$action&id=$id");
        exit;
    }
}

// --- Database Operation ---
if ($action == 'add') {
    // --- ADD a new product ---
    if (!$image_path_for_db) {
        $_SESSION['error_message'] = 'Product image is required for new products.';
        header("Location: edit_product.php?action=add");
        exit;
    }
    
    $sql = "INSERT INTO products (name, description, category, price_range, image) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $description, $category, $price_range, $image_path_for_db);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Product added successfully!';
    } else {
        $_SESSION['error_message'] = 'Error adding product: ' . $stmt->error;
    }
    $stmt->close();

} elseif ($action == 'edit' && $id > 0) {
    // --- UPDATE an existing product ---
    if ($image_path_for_db) {
        // A new image was uploaded, so update the image field
        // And delete the old one
        $stmt_old_img = $conn->prepare("SELECT image FROM products WHERE id = ?");
        $stmt_old_img->bind_param("i", $id);
        $stmt_old_img->execute();
        $res = $stmt_old_img->get_result();
        if ($res->num_rows > 0) {
            $old_image_path = '../' . $res->fetch_assoc()['image'];
            // Security: Ensure the file is within the uploads directory
            if (strpos(realpath($old_image_path), realpath('../uploads/products/')) === 0 && file_exists($old_image_path) && is_file($old_image_path)) {
                unlink($old_image_path);
            }
        }
        $stmt_old_img->close();

        $sql = "UPDATE products SET name=?, description=?, category=?, price_range=?, image=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $description, $category, $price_range, $image_path_for_db, $id);
    } else {
        // No new image, just update other fields
        $sql = "UPDATE products SET name=?, description=?, category=?, price_range=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $name, $description, $category, $price_range, $id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = 'Product updated successfully!';
    } else {
        $_SESSION['error_message'] = 'Error updating product: ' . $stmt->error;
    }
    $stmt->close();
} else {
    $_SESSION['error_message'] = 'Invalid action.';
}

header('Location: manage_products.php');
exit;
$conn->close();
