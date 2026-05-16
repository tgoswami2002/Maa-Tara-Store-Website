<?php
$page_title = 'Edit Product';
include 'admin_header.php';
require_once '../include/db_connect.php';
require_once '../include/permission_middleware.php'; // Include permission middleware

// Only allow 'admin' role to access this page
redirect_unless_authorized('admin', 'manage_products.php');

$conn = $GLOBALS['conn'];
$action = $_GET['action'] ?? 'add';
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$product = [
    'id' => '',
    'name' => '',
    'description' => '',
    'category' => '',
    'price_range' => '',
    'image' => ''
];

if ($action == 'edit' && $product_id > 0) {
    $page_title = 'Edit Product';
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
    } else {
        $_SESSION['error_message'] = 'Product not found.';
        header("Location: manage_products.php");
        exit;
    }
    $stmt->close();
} else {
    $page_title = 'Add New Product';
}

// Fetch categories for the dropdown
$category_result = $conn->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
$categories = $category_result->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid">
    <h1 class="mt-4"><?php echo htmlspecialchars($page_title); ?></h1>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Product Details
        </div>
        <div class="card-body">
            <form action="handle_product.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <!-- Hidden fields for action and product ID -->
                <input type="hidden" name="action" value="<?php echo htmlspecialchars($action); ?>">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">

                <div class="mb-3">
                    <label for="name" class="form-label">Product Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input list="category-list" class="form-control" id="category" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>
                        <datalist id="category-list">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat['category']); ?>">
                            <?php endforeach; ?>
                        </datalist>
                        <div class="form-text">You can type a new category or select an existing one.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="price_range" class="form-label">Price Range</label>
                        <input type="text" class="form-control" id="price_range" name="price_range" value="<?php echo htmlspecialchars($product['price_range']); ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Product Image</label>
                    <input type="file" class="form-control" id="image" name="image" <?php echo ($action == 'add') ? 'required' : ''; ?>>
                    <div class="form-text">Upload a new image. If editing, this will replace the existing image. Max 5MB.</div>
                    <?php if ($action == 'edit' && !empty($product['image'])): ?>
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="../<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="150">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save Product</button>
                    <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
