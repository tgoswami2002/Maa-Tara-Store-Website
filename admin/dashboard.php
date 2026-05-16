<?php
$page_title = 'Dashboard';
include 'admin_header.php';
require_once '../include/db_connect.php';

$conn = get_db_connection();

// --- Fetch Statistics from Database ---

// 1. Total Products
$product_count_res = $conn->query("SELECT COUNT(id) as count FROM products");
$product_count = $product_count_res->fetch_assoc()['count'];

// 2. Pending Inquiries
$inquiry_count_res = $conn->query("SELECT COUNT(id) as count FROM inquiries WHERE status = 'Pending'");
$inquiry_count = $inquiry_count_res->fetch_assoc()['count'];

// 3. Total Customers
$user_count_res = $conn->query("SELECT COUNT(id) as count FROM users");
$user_count = $user_count_res->fetch_assoc()['count'];

// 4. Total Gallery Images
$gallery_count_res = $conn->query("SELECT COUNT(id) as count FROM gallery");
$gallery_count = $gallery_count_res->fetch_assoc()['count'];

// 5. Recent Inquiries (last 5)
$recent_inquiries_res = $conn->query("SELECT id, name, email, created_at, status FROM inquiries ORDER BY created_at DESC LIMIT 5");
$recent_inquiries = $recent_inquiries_res->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid">
    <h1 class="mt-4">Dashboard</h1>
    <p class="lead mb-4">Welcome back, <?php echo htmlspecialchars($_SESSION['admin_username'] ?? ''); ?>! Here's a summary of your website's activity.</p>

    <!-- Stat Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 slide-up">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-1 fw-bold"><?php echo $product_count; ?></div>
                            <div>Total Products</div>
                        </div>
                        <i class="fas fa-box-open fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="manage_products.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 slide-up">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-1 fw-bold"><?php echo $inquiry_count; ?></div>
                            <div>Pending Inquiries</div>
                        </div>
                        <i class="fas fa-envelope-open-text fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="manage_inquiries.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 slide-up">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-1 fw-bold"><?php echo $user_count; ?></div>
                            <div>Registered Customers</div>
                        </div>
                        <i class="fas fa-users fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="manage_users.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 slide-up">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fs-1 fw-bold"><?php echo $gallery_count; ?></div>
                            <div>Gallery Images</div>
                        </div>
                        <i class="fas fa-images fa-3x"></i>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="manage_gallery.php">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Inquiries Table -->
    <div class="card mt-4 slide-up">
        <div class="card-header">
            <i class="fas fa-history"></i> Recent Inquiries
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recent_inquiries)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No recent inquiries found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recent_inquiries as $inquiry): ?>
                                <tr class="slide-up">
                                    <td><?php echo $inquiry['id']; ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                    <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                                    <td><?php echo date("d M Y, h:i A", strtotime($inquiry['created_at'])); ?></td>
                                    <td><span class="badge bg-<?php echo $inquiry['status'] == 'Pending' ? 'warning' : 'success'; ?>"><?php echo htmlspecialchars($inquiry['status']); ?></span></td>
                                    <td>
                                        <a href="manage_inquiries.php?view=<?php echo urlencode($inquiry['id']); ?>" class="btn btn-sm btn-primary">View</a>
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    gsap.registerPlugin(ScrollTrigger);

    // Slide-up animation for elements with the .slide-up class
    gsap.utils.toArray('.slide-up').forEach(element => {
        gsap.fromTo(element, {opacity: 0, y: 50}, {
            opacity: 1,
            y: 0,
            duration: 0.8,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: element,
                start: 'top 80%',
                toggleActions: 'play none none none',
            }
        });
    });
});
</script>

<?php
$conn->close();
include 'admin_footer.php';
?>