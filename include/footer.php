</main> <!-- Closes the main tag opened in header.php -->

<footer class="footer bg-dark text-white">
    <div class="container">
        <div class="row">
            <!-- About Section -->
            <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                <h5 class="text-uppercase">Maa Tara Store</h5>
                <p>
                    Your trusted partner for premium glass and hardware solutions. We are dedicated to providing top-quality products and services to meet all your construction and decoration needs.
                </p>
                <div class="social-icons mt-4">
                    <a href="https://www.facebook.com/maatara" target="_blank" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/maatara" target="_blank" class="text-white me-2"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', WHATSAPP_NUMBER); ?>" target="_blank" class="text-white me-2"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Quick Links Section -->
            <div class="col-lg-2 col-md-6 mb-4 mb-lg-0">
                <h5 class="text-uppercase">Quick Links</h5>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>products.php">Products</a></li>
                    <li><a href="<?php echo BASE_URL; ?>services.php">Services</a></li>
                    <li><a href="<?php echo BASE_URL; ?>gallery.php">Gallery</a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Contact Info Section -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="text-uppercase">Contact</h5>
                <ul class="list-unstyled">
                    <li><i class="fas fa-map-marker-alt me-2"></i> Jirat Post Office Para, Jirat, Hooghly, 712501</li>
                    <li><i class="fas fa-phone me-2"></i> <?php echo CONTACT_PHONE; ?></li>
                    <li><i class="fas fa-envelope me-2"></i> <?php echo ADMIN_EMAIL; ?></li>
                    <li><i class="fab fa-whatsapp me-2"></i> <?php echo WHATSAPP_NUMBER; ?></li>
                </ul>
            </div>

            <!-- Admin/Login Link Section -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <h5 class="text-uppercase">Business Area</h5>
                <ul class="list-unstyled">
                    <li><a href="<?php echo BASE_URL; ?>login.php">Customer Login</a></li>
                    <li><a href="<?php echo BASE_URL; ?>admin/">Admin Login</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                </ul>
            </div>
        </div>

        <div class="text-center p-3 mt-4" style="background-color: rgba(0, 0, 0, 0.2);">
            &copy; <?php echo date('Y'); ?> Copyright:
            <a class="text-white" href="<?php echo BASE_URL; ?>"><?php echo SITE_NAME; ?></a>. All Rights Reserved.
        </div>
    </div>
</footer>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', WHATSAPP_NUMBER); ?>?text=Hello%20Maa%20Tara%20Store,%20I%20have%20an%20inquiry." class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp whatsapp-my-float"></i>
</a>


<!-- Bootstrap JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

<!-- Custom JS -->
<script src="<?php echo BASE_URL; ?>assets/js/script.js"></script>

<!-- GSAP and ScrollTrigger CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<!-- Custom GSAP Animations -->
<script src="assets/js/gsap_animations.js" defer></script>

</body>
</html>
