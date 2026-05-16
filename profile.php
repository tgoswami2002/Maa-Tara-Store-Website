<?php
require_once 'include/config.php';

// --- Authentication Check ---
// If the user is not logged in, redirect to the login page
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$page_title = 'My Profile - Maa Tara Store';
include 'include/header.php';

// Fetch user data from the database
require_once 'include/db_connect.php';
$conn = get_db_connection();
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email, phone, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // This should not happen if session is valid, but as a fallback
    session_destroy();
    $_SESSION['error_message'] = "An error occurred. Please log in again.";
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}
?>

<section class="profile-section section-padding bg-light-gray">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title">
                    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                    <p>This is your personal dashboard. You can manage your profile and view your inquiries here.</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Profile Information Card -->
            <div class="col-lg-6 slide-up">
                <div class="card h-100">
                    <div class="card-header">
                        <h4 class="card-title mb-0"><i class="fas fa-user-circle me-2"></i>My Profile</h4>
                    </div>
                    <div class="card-body">
                        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
                        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
                        <p><strong>Member Since:</strong> <?php echo date("F j, Y", strtotime($user['created_at'])); ?></p>
                        <hr>
                        <a href="edit-profile.php" class="btn btn-secondary me-3">Edit Profile</a>
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>

            <!-- Inquiries Overview Card -->
            <div class="col-lg-6 slide-up">
                <div class="card h-100">
                    <div class="card-header">
                        <h4 class="card-title mb-0"><i class="fas fa-file-invoice me-2"></i>My Inquiries</h4>
                    </div>
                    <div class="card-body">
                        <p>You can view the status and details of all the product inquiries you have made.</p>
                        <?php
                        // Fetch count of user's inquiries
                        $inq_stmt = $conn->prepare("SELECT COUNT(*) as inquiry_count FROM inquiries WHERE user_id = ?");
                        $inq_stmt->bind_param("i", $user_id);
                        $inq_stmt->execute();
                        $inq_result = $inq_stmt->get_result();
                        $inquiry_count = $inq_result->fetch_assoc()['inquiry_count'];
                        $inq_stmt->close();
                        ?>
                        <p class="lead">You have made <strong><?php echo $inquiry_count; ?></strong> inquiries.</p>
                        <a href="my-inquiries.php" class="btn btn-primary">View All Inquiries</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
include 'include/footer.php';
?>