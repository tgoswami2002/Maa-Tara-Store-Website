<?php
include 'include/header.php';
?>
<section class="login-section auth-page-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card shadow-lg slide-up anim-auth-card light-card">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">Customer Login</h2>
                        
                        <?php
                        // Display feedback messages
                        if (isset($_SESSION['error_message'])) {
                            echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                            unset($_SESSION['error_message']);
                        }
                        if (isset($_SESSION['success_message'])) {
                            echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                            unset($_SESSION['success_message']);
                        }
                        ?>

                        <form action="include/handle_login.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control anim-auth-input" id="username" name="username" required>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="password-wrapper">
                                    <input type="password" class="form-control anim-auth-input" id="password" name="password" required>
                                    <button type="button" class="password-toggle-btn"><i class="fas fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg anim-auth-btn">Login</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center py-3">
                        <p class="mb-0">Don't have an account? <a href="signup.php">Sign Up</a></p>
                        <p class="mb-0 mt-2"><a href="#" class="small">Forgot Password?</a></p>
                        <p class="mb-0 mt-3"><a href="admin/" class="btn btn-sm btn-outline-secondary anim-btn">Login as Admin</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'include/footer.php';
?>
