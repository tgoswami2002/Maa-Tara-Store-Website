<?php
$page_title = 'Welcome to Maa Tara Store';
$page_description = 'Your premier destination for quality glass and hardware solutions in Kolkata. We offer a wide range of products including custom-cut glass, mirrors, and more.';
$page_keywords = 'Maa Tara Store, glass shop, hardware store, Kolkata, window glass, mirror';
include 'include/header.php';
?>

<!-- Hero Section -->
<section class="page-header text-center text-white">
    <div class="container hero-overlay" style="border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">Welcome to Maa Tara Store</h1>
        <p class="lead fw-normal">Your Premier Destination for Quality Glass and Hardware</p>
        <p>From custom-cut glass to durable hardware, we provide everything you need for your residential and commercial projects. Explore our products and services to find the perfect fit.</p>
        <a href="products.php" class="btn btn-primary btn-lg mt-3 anim-btn">Explore Products</a>
        <a href="contact.php" class="btn btn-outline-light btn-lg mt-3 anim-btn">Get a Quote</a>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Our Popular Products</h2>
            <p>Discover our best-selling products, trusted by customers for their quality and durability.</p>
        </div>
        <div class="row g-4">
            <?php
            // Include database connection
            require_once 'include/db_connect.php';

            $featured_products = [];
            // Fetch products from the database
            try {
                $conn = get_db_connection();
                $sql = "SELECT name, image, description FROM products ORDER BY created_at DESC LIMIT 4";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $featured_products[] = $row;
                    }
                }
            } catch (Exception $e) {
                error_log("Error fetching featured products: " . $e->getMessage());
                // Optionally, display a user-friendly message or fallback to static content
            }
            foreach ($featured_products as $product) {
            ?>
            <div class="col-md-6 col-lg-3 d-flex align-items-stretch">
                <div class="card h-100 anim-card-hover">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($product['description']); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                         <a href="products.php" class="btn btn-outline-primary w-100 anim-btn">View Details</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us-section section-padding bg-light-gray">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Us?</h2>
            <p>Decades of experience and a commitment to excellence.</p>
        </div>
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="trust-icon mb-3"><i class="fas fa-medal"></i></div>
                    <h4>Quality Assurance</h4>
                    <p>We source only the finest materials and ensure every product meets rigorous quality standards. Your satisfaction is our guarantee.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="trust-icon mb-3"><i class="fas fa-users-cog"></i></div>
                    <h4>Expert Team</h4>
                    <p>Our skilled professionals have years of experience in glass cutting, polishing, and installation, providing you with expert advice and service.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <div class="trust-icon mb-3"><i class="fas fa-handshake"></i></div>
                    <h4>Customer Trust</h4>
                    <p>We build lasting relationships with our clients by offering transparent pricing, reliable service, and dedicated support for every project.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section-padding">
    <div class="container text-center">
        <h2 class="mb-4">Have a Custom Project in Mind?</h2>
        <p class="lead mb-4">We specialize in custom glass and hardware solutions tailored to your unique specifications. Let's discuss your ideas and bring them to life.</p>
        <a href="contact.php" class="btn btn-primary btn-lg anim-btn">Contact Us for a Consultation</a>
    </div>
</section>

<?php
include 'include/footer.php';
?>
