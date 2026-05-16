<?php
$page_title = 'Our Products - Glass and Hardware';
$page_description = 'Browse our extensive collection of glass and hardware products. We offer window glass, mirrors, designer glass, toughened glass, doors, frames, and more.';
$page_keywords = 'products, glass products, hardware items, buy glass, window glass, mirror glass';
require_once 'include/db_connect.php'; // Ensure the database connection is included

// Fetch products from the database
function get_products($category = null, $search = null) {
    $conn = get_db_connection();
    $sql = "SELECT * FROM products";
    $conditions = [];
    $params = [];
    $types = '';

    if ($category) {
        $conditions[] = "category = ?";
        $params[] = $category;
        $types .= 's';
    }
    if ($search) {
        $conditions[] = "(name LIKE ? OR description LIKE ?)";
        $search_param = "%{$search}%";
        $params[] = $search_param;
        $params[] = $search_param;
        $types .= 'ss';
    }

    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(' AND ', $conditions);
    }
    
    $sql .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($sql);

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    $products = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    
    return $products;
}

// Get filter parameters from URL
$selected_category = $_GET['category'] ?? null;
$search_query = $_GET['search'] ?? null;

$products = get_products($selected_category, $search_query);

// Fetch categories for the filter dropdown
$conn_category = get_db_connection();
$category_result = $conn_category->query("SELECT DISTINCT category FROM products ORDER BY category ASC");
$categories = $category_result->fetch_all(MYSQLI_ASSOC);
$conn_category->close();

include 'include/header.php';
?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container hero-overlay" style="border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">Our Products</h1>
        <p class="lead">High-Quality Glass and Hardware for Every Need</p>
    </div>
</section>

<!-- Products Section -->
<section class="products-section section-padding">
    <div class="container">
        <!-- Filter and Search Bar -->
        <div class="row mb-5">
            <div class="col-md-8 mx-auto">
                <form action="products.php" method="GET" class="d-flex flex-column flex-md-row gap-2">
                    <input type="text" name="search" class="form-control" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_query ?? ''); ?>">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['category']); ?>" <?php if ($selected_category == $cat['category']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($cat['category']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary anim-btn">Filter</button>
                </form>
            </div>
        </div>

        <!-- Product Grid -->
        <div class="row g-4">
            <?php if (empty($products)): ?>
                <div class="col-12">
                    <div class="alert alert-warning text-center">
                        No products found matching your criteria. Please try a different search or filter.
                    </div>
                </div>
            <?php else: ?>
                <?php
                $is_logged_in = isset($_SESSION['user_id']) ? 'true' : 'false';
                foreach ($products as $product):
                ?>
                    <div class="col-md-6 col-lg-4 col-xl-3 d-flex align-items-stretch">
                        <div class="card h-100 w-100 anim-card-hover">
                            <img src="<?php echo BASE_URL . htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text text-muted small flex-grow-1"><?php echo htmlspecialchars($product['description']); ?></p>
                                <p class="card-price mb-3">
                                    <strong>Price:</strong> <?php echo htmlspecialchars($product['price_range']); ?>
                                </p>
                                <a href="#" class="btn btn-primary mt-auto btn-inquiry anim-btn" data-product-id="<?php echo $product['id']; ?>" data-is-logged-in="<?php echo $is_logged_in; ?>">Add to Inquiry</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
include 'include/footer.php';
?>
