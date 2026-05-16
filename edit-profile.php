<?php
require_once 'include/config.php';

// --- Authentication Check ---
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}

$page_title = 'Edit Profile - Maa Tara Store';
include 'include/header.php';

// Fetch user data from the database
require_once 'include/db_connect.php';
$conn = $GLOBALS['conn'];
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email, phone FROM users WHERE id = ?");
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

<section class="edit-profile-section py-5 bg-light-gray">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section-title">
                    <h2>Edit Your Profile</h2>
                    <p>Update your personal information and password.</p>
                </div>

                <?php
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                    unset($_SESSION['success_message']);
                }
                if (isset($_SESSION['error_message'])) {
                    echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                    unset($_SESSION['error_message']);
                }
                ?>

                <div class="card">
                    <div class="card-body">
                        <form action="include/handle_edit_profile.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <h5 class="mb-3">Personal Information</h5>
                            <div class="mb-2">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-2">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                            </div>

                            <hr class="my-4">

                            <h5 class="mb-3">Change Password</h5>
                            <p class="text-muted small">Leave the password fields blank if you don't want to change your password.</p>
                            <div class="mb-2">
                                <label for="current_password" class="form-label">Current Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control" id="current_password" name="current_password">
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                                <div class="form-text">Required to change email or password.</div>
                            </div>
                            <div class="mb-2">
                                <label for="new_password" class="form-label">New Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="mb-2">
                                <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password">
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="profile.php" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'include/footer.php';
?>
