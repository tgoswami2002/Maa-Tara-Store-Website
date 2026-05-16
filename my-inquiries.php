<?php
$page_title = 'My Inquiries - Maa Tara Store';
$page_description = 'View your past inquiries and their status with Maa Tara Store.';
$page_keywords = 'my inquiries, inquiry history, customer inquiries';
require_once 'include/db_connect.php'; // Includes config.php and starts session

// --- Authentication Check ---
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "You must be logged in to view your inquiries.";
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$conn = $GLOBALS['conn'];
$user_id = $_SESSION['user_id'];

// Fetch user's inquiries
$sql_inquiries = "SELECT id, message, status, created_at FROM inquiries WHERE user_id = ? ORDER BY created_at DESC";
$stmt_inquiries = $conn->prepare($sql_inquiries);
$stmt_inquiries->bind_param("i", $user_id);
$stmt_inquiries->execute();
$user_inquiries = $stmt_inquiries->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt_inquiries->close();

include 'include/header.php';
?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container" style="background-color: rgba(0, 0, 0, 0.5); border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">My Inquiries</h1>
        <p class="lead">Track the status of your past product inquiries.</p>
    </div>
</section>

<!-- My Inquiries Section -->
<section class="my-inquiries-section section-padding">
    <div class="container">
        <?php if (empty($user_inquiries)): ?>
            <div class="alert alert-info text-center">
                You have not submitted any inquiries yet. <a href="products.php">Browse our products</a> to get started!
            </div>
        <?php else: ?>
            <?php foreach ($user_inquiries as $inquiry): ?>
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Inquiry #<?php echo $inquiry['id']; ?></h5>
                        <span class="badge bg-<?php 
                            if ($inquiry['status'] == 'Pending') echo 'warning text-dark';
                            else if ($inquiry['status'] == 'Responded') echo 'success';
                            else if ($inquiry['status'] == 'Closed') echo 'secondary';
                            else echo 'info';
                        ?>"><?php echo htmlspecialchars($inquiry['status']); ?></span>
                    </div>
                    <div class="card-body">
                        <p><strong>Date Submitted:</strong> <?php echo date("F j, Y, g:i a", strtotime($inquiry['created_at'])); ?></p>
                        <?php if (!empty($inquiry['message'])): ?>
                            <p><strong>Your Message:</strong></p>
                            <div class="alert alert-light p-3"><?php echo nl2br(htmlspecialchars($inquiry['message'])); ?></div>
                        <?php endif; ?>
                        
                        <h6>Inquired Products:</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Price Range</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch products for this specific inquiry
                                    $sql_products = "SELECT p.name, p.price_range, ii.quantity 
                                                    FROM inquiry_items ii
                                                    JOIN products p ON ii.product_id = p.id
                                                    WHERE ii.inquiry_id = ?";
                                    $stmt_products = $conn->prepare($sql_products);
                                    $stmt_products->bind_param("i", $inquiry['id']);
                                    $stmt_products->execute();
                                    $inquired_products = $stmt_products->get_result()->fetch_all(MYSQLI_ASSOC);
                                    $stmt_products->close();

                                    if (empty($inquired_products)): ?>
                                        <tr><td colspan="3" class="text-muted">No products found for this inquiry.</td></tr>
                                    <?php else: ?>
                                        <?php foreach ($inquired_products as $product): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($product['name']); ?></td>
                                                <td><?php echo htmlspecialchars($product['quantity']); ?></td>
                                                <td><?php echo htmlspecialchars($product['price_range']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php
include 'include/footer.php';
?>
