<?php
$page_title = 'Sign Up - Create Your Account';
$page_description = 'Create an account with Maa Tara Store to enjoy a personalized experience, track your inquiries, and manage your profile.';
$page_keywords = 'signup, create account, register, new customer';

// If user is already logged in, redirect to profile page
require_once 'include/config.php';
if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

include 'include/header.php';
?>

<section class="signup-section auth-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7 col-xl-6">
                <div class="card shadow-lg anim-auth-card light-card">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">Create an Account</h2>
                        
                        <?php
                        // Display feedback messages from session
                        if (isset($_SESSION['error_message'])) {
                            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                            unset($_SESSION['error_message']);
                        }
                        ?>

                        <form action="include/handle_signup.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input type="text" class="form-control anim-auth-input" id="name" name="name" required>
                                <div class="form-text">This will be your username.</div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control anim-auth-input" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control anim-auth-input" id="phone" name="phone" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control anim-auth-input" id="password" name="password" required minlength="8">
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                                <div class="form-text">Password must be at least 8 characters long.</div>
                            </div>
                            <div class="mb-4">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control anim-auth-input" id="confirm_password" name="confirm_password" required>
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg anim-auth-btn">Sign Up</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <p class="mb-0">Already have an account? <a href="<?php echo BASE_URL; ?>login.php">Log In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'include/footer.php';
?>
