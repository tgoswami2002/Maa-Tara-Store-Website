<?php
$page_title = 'Inquiry Cart - Your Selected Products';
$page_description = 'Review the products you\'ve added to your inquiry cart. Adjust quantities, remove items, and submit your inquiry to Maa Tara Store.';
$page_keywords = 'inquiry cart, glass cart, hardware cart, submit inquiry';
require_once 'include/db_connect.php'; // Includes config.php and starts session

$conn = get_db_connection();
$cart = $_SESSION['inquiry_cart'] ?? [];
$cart_products = [];
$total_items = 0;

if (!empty($cart)) {
    $product_ids = implode(',', array_keys($cart));
    $sql = "SELECT id, name, price_range, image FROM products WHERE id IN ($product_ids)";
    $result = $conn->query($sql);
    while ($product = $result->fetch_assoc()) {
        $product_id = $product['id'];
        $product['quantity'] = $cart[$product_id]['quantity'];
        $cart_products[] = $product;
        $total_items += $product['quantity'];
    }
}

// Pre-fill user details if logged in
$user_name = '';
$user_email = '';
$user_phone = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_data = $stmt->get_result()->fetch_assoc();
    if ($user_data) {
        $user_name = $user_data['name'];
        $user_email = $user_data['email'];
        $user_phone = $user_data['phone'];
    }
    $stmt->close();
}

include 'include/header.php';
?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container hero-overlay" style="border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">Your Inquiry Cart</h1>
        <p class="lead">Review your selected items and submit your inquiry.</p>
    </div>
</section>

<!-- Inquiry Cart Section -->
<section class="inquiry-cart-section section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h4>Products in Your Cart (<span id="cart-item-count"><?php echo $total_items; ?></span> items)</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($cart_products)): ?>
                            <div class="alert alert-info text-center">Your inquiry cart is empty. <a href="products.php">Start adding products!</a></div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Price Range</th>
                                            <th>Quantity</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($cart_products as $product):
                                            // Ensure proper escaping for HTML attributes
                                            $productId = htmlspecialchars($product['id']);
                                            $productName = htmlspecialchars($product['name']);
                                            $priceRange = htmlspecialchars($product['price_range']);
                                            $imageUrl = htmlspecialchars(BASE_URL . $product['image']);
                                            $currentQuantity = htmlspecialchars($product['quantity']);
                                        ?>
                                            <tr data-product-id="<?php echo $productId; ?>">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <img src="<?php echo $imageUrl; ?>" alt="<?php echo $productName; ?>" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                                                        <?php echo $productName; ?>
                                                    </div>
                                                </td>
                                                <td><?php echo $priceRange; ?></td>
                                                <td>
                                                    <input type="number" class="form-control form-control-sm cart-quantity" value="<?php echo $currentQuantity; ?>" min="1" data-product-id="<?php echo $productId; ?>" style="width: 70px;">
                                                </td>
                                                <td>
                                                    <button class="btn btn-danger btn-sm remove-from-cart" data-product-id="<?php echo $productId; ?>"><i class="fas fa-trash"></i> Remove</button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <button class="btn btn-warning" id="clear-cart">Clear Cart</button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Submit Your Inquiry</h4>
                    </div>
                    <div class="card-body">
                        <?php if (empty($cart_products)): ?>
                            <p class="text-center text-muted">Please add products to your cart to submit an inquiry.</p>
                        <?php else: ?>
                            <form id="inquiryForm" class="ajax-form" action="include/handle_inquiry.php" method="POST">
                                <div class="form-messages mb-3"></div>

                                <input type="hidden" name="user_id" value="<?php echo isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['user_id']) : ''; ?>">

                                <div class="mb-3">
                                    <label for="inq_name" class="form-label">Your Name</label>
                                    <input type="text" class="form-control" id="inq_name" name="name" value="<?php echo htmlspecialchars($user_name); ?>" required <?php echo isset($_SESSION['user_id']) ? 'readonly' : ''; ?>>
                                </div>
                                <div class="mb-3">
                                    <label for="inq_email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="inq_email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" required <?php echo isset($_SESSION['user_id']) ? 'readonly' : ''; ?>>
                                </div>
                                <div class="mb-3">
                                    <label for="inq_phone" class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" id="inq_phone" name="phone" value="<?php echo htmlspecialchars($user_phone); ?>" required <?php echo isset($_SESSION['user_id']) ? 'readonly' : ''; ?>>
                                </div>
                                <div class="mb-3">
                                    <label for="inq_message" class="form-label">Additional Message (Optional)</label>
                                    <textarea class="form-control" id="inq_message" name="message" rows="4"></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg">Submit Inquiry</button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$conn->close();
include 'include/footer.php';
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Function to update the cart counter in the header
    const updateHeaderCartCounter = (count) => {
        const cartCounter = document.getElementById('cart-counter');
        if (cartCounter) {
            cartCounter.textContent = count;
        }
    };

    // Function to update local cart item count display
    const updateLocalCartItemCount = () => {
        const rows = document.querySelectorAll('.table tbody tr[data-product-id]');
        let total = 0;
        rows.forEach(row => {
            const quantityInput = row.querySelector('.cart-quantity');
            if (quantityInput) {
                total += parseInt(quantityInput.value);
            }
        });
        document.getElementById('cart-item-count').textContent = total;
        updateHeaderCartCounter(total); // Also update header
    };

    // --- Update Quantity in Cart ---
    document.querySelectorAll('.cart-quantity').forEach(input => {
        input.addEventListener('change', function() {
            const productId = this.dataset.productId;
            const newQuantity = parseInt(this.value);

            if (newQuantity < 1) {
                // If quantity drops to 0, consider removing the item
                if (confirm('Do you want to remove this product from the cart?')) {
                    handleCartAction('remove', productId);
                } else {
                    this.value = 1; // Revert to 1 if user cancels removal
                }
                return;
            }

            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('product_id', productId);
            formData.append('quantity', newQuantity);
            formData.append('csrf_token', getCsrfToken());

            fetch('include/cart_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // console.log(data.message);
                    updateLocalCartItemCount();
                    // Optionally, update total prices if displayed
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error updating cart quantity:', error);
                alert('An error occurred while updating quantity.');
            });
        });
    });

    // --- Remove From Cart ---
    document.querySelectorAll('.remove-from-cart').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Are you sure you want to remove this product from your inquiry cart?')) {
                const productId = this.dataset.productId;
                handleCartAction('remove', productId);
            }
        });
    });

    // --- Clear Cart ---
    const clearCartButton = document.getElementById('clear-cart');
    if (clearCartButton) {
        clearCartButton.addEventListener('click', function() {
            if (confirm('Are you sure you want to clear your entire inquiry cart?')) {
                handleCartAction('clear');
            }
        });
    }

    // Generic function to handle cart actions (remove, clear)
    function handleCartAction(actionType, productId = null) {
        const formData = new FormData();
        formData.append('action', actionType);
        if (productId) {
            formData.append('product_id', productId);
        }
        formData.append('csrf_token', getCsrfToken());

        fetch('include/cart_handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // console.log(data.message);
                // Reload page or remove item from DOM
                window.location.reload(); 
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error('Error performing cart action:', error);
            alert('An error occurred during the cart operation.');
        });
    }
});
</script>
