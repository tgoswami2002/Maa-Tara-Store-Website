<?php
require_once 'config.php'; // Includes session_start()
validate_csrf_token();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Invalid request.', 'cart_count' => 0];

if (isset($_SESSION['inquiry_cart'])) {
    $response['cart_count'] = count($_SESSION['inquiry_cart']);
}

$action = $_POST['action'] ?? null;
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

// Ensure cart is initialized
if (!isset($_SESSION['inquiry_cart']) || !is_array($_SESSION['inquiry_cart'])) {
    $_SESSION['inquiry_cart'] = [];
}

switch ($action) {
    case 'add':
        if ($product_id > 0) {
            if (isset($_SESSION['inquiry_cart'][$product_id])) {
                // If product already in cart, increment quantity
                $_SESSION['inquiry_cart'][$product_id]['quantity'] += $quantity;
            } else {
                // Add new product to cart
                // In a real scenario, you might fetch product details from DB here
                $_SESSION['inquiry_cart'][$product_id] = [
                    'product_id' => $product_id,
                    'quantity' => $quantity
                ];
            }
            $response['success'] = true;
            $response['message'] = 'Product added to inquiry cart.';
        } else {
            $response['message'] = 'Invalid product ID.';
        }
        break;

    case 'update':
        if ($product_id > 0 && $quantity >= 0) {
            if (isset($_SESSION['inquiry_cart'][$product_id])) {
                if ($quantity > 0) {
                    $_SESSION['inquiry_cart'][$product_id]['quantity'] = $quantity;
                    $response['success'] = true;
                    $response['message'] = 'Inquiry cart updated.';
                } else {
                    // If quantity is 0, remove product
                    unset($_SESSION['inquiry_cart'][$product_id]);
                    $response['success'] = true;
                    $response['message'] = 'Product removed from inquiry cart.';
                }
            } else {
                $response['message'] = 'Product not found in cart.';
            }
        } else {
            $response['message'] = 'Invalid product ID or quantity.';
        }
        break;

    case 'remove':
        if ($product_id > 0) {
            if (isset($_SESSION['inquiry_cart'][$product_id])) {
                unset($_SESSION['inquiry_cart'][$product_id]);
                $response['success'] = true;
                $response['message'] = 'Product removed from inquiry cart.';
            } else {
                $response['message'] = 'Product not found in cart.';
            }
        } else {
            $response['message'] = 'Invalid product ID.';
        }
        break;
    
    case 'clear':
        $_SESSION['inquiry_cart'] = [];
        $response['success'] = true;
        $response['message'] = 'Inquiry cart cleared.';
        break;

    case 'get_count':
        // No additional logic needed, count already set at the beginning
        $response['success'] = true;
        $response['message'] = 'Cart count retrieved.';
        break;
}

$response['cart_count'] = count($_SESSION['inquiry_cart']);
$response['csrf_token'] = generate_csrf_token();
echo json_encode($response);
exit;
?>
