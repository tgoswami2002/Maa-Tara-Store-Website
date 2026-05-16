<?php
$page_title = 'Manage Products';
require_once '../include/db_connect.php'; // Ensure DB connection is established first
require_once '../include/permission_middleware.php'; // Include permission middleware

$conn = get_db_connection(); // Get connection here, before any logic

$action = $_GET['action'] ?? 'view';
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Delete Action - This block must be BEFORE any output
if ($action == 'delete' && $product_id > 0) {
    if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
        die('Invalid CSRF token');
    }
    unset($_SESSION['csrf_token']); // Consume token

    // Only allow admins to delete products
    if (!is_admin()) {
        $_SESSION['error_message'] = "You do not have permission to delete products.";
        header("Location: manage_products.php");
        exit;
    }
    // First, get the image path to delete the file
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        $image_path = '../' . $product['image'];
        // Security: Ensure the file is within the uploads directory
        if (strpos(realpath($image_path), realpath('../uploads/products/')) === 0 && file_exists($image_path)) {
            unlink($image_path); // Delete the image file
        }
    }
    $stmt->close();
    
    // Then, delete the record from the database
    $delete_stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $delete_stmt->bind_param("i", $product_id);
    if ($delete_stmt->execute()) {
        $_SESSION['success_message'] = "Product deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting product.";
    }
    $delete_stmt->close();
    header("Location: manage_products.php");
    exit;
}

include 'admin_header.php'; // Now this is included after possible redirection

// Fetch all products for the view table
$products_res = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $products_res->fetch_all(MYSQLI_ASSOC);

// Fetch categories for the form
$category_result = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
$categories = $category_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid">
    <h1 class="mt-4">Manage Products</h1>
    
    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-box-open me-2"></i>All Products</span>
            <?php if (is_admin()): ?>
                <a href="edit_product.php?action=add" class="btn btn-primary"><i class="fas fa-plus me-1"></i> Add New Product</a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price Range</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                            <tr><td colspan="5" class="text-center">No products found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="80"></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                                    <td><?php echo htmlspecialchars($product['price_range']); ?></td>
                                    <td>
                                        <?php if (is_admin()): ?>
                                            <a href="edit_product.php?action=edit&id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                            <a href="manage_products.php?action=delete&id=<?php echo $product['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?');"><i class="fas fa-trash"></i></a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php';
$conn->close();
?>
