<?php
$page_title = 'Contact Us - Get in Touch with Maa Tara Store';
$page_description = 'Contact Maa Tara Store for inquiries, quotes, or service requests. Find our address, phone number, email, and a map to our location in Jirat.';
$page_keywords = 'contact maa tara store, glass store contact, hardware store address, glass shop jirat';
include 'include/header.php';
require_once 'include/db_connect.php';

$conn = get_db_connection();

// Fetch all site settings for contact details
$settings_res = $conn->query("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('address', 'contact_phone', 'contact_email', 'contact_whatsapp', 'google_map_url')");
$settings = [];
while ($row = $settings_res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

$address = $settings['address'] ?? 'Jirat Post Office Para, Jirat, Hooghly, 712501';
$phone = $settings['contact_phone'] ?? '918617868274';
$email = $settings['contact_email'] ?? 'bhattacharyaankush4@gmail.com';
$whatsapp = $settings['contact_whatsapp'] ?? '918617868274';
$google_map_url = $settings['google_map_url'] ?? '';

// Check if the URL from the database is a valid Google Maps Embed URL
if (strpos($google_map_url, 'https://www.google.com/maps/embed') !== 0) {
    // Use the provided embed URL as a default if no valid URL is found in the database.
    $map_url = "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d545.5556673673399!2d88.468895004278!3d23.09539576088075!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f8e93418322e07%3A0x936c80b2dd1391bb!2sTonu%20Tea%20Stall!5e0!3m2!1sen!2sin!4v1768371033659!5m2!1sen!2sin";
} else {
    $map_url = $google_map_url;
}

?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container hero-overlay" style="border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">Contact Us</h1>
        <p class="lead">We're Here to Help. Reach Out to Us Anytime.</p>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section section-padding">
    <div class="container">
        <div class="row g-5">
            <!-- Contact Form -->
            <div class="col-lg-7">
                <div class="section-title text-start">
                    <h2>Send Us a Message</h2>
                    <p>Have a question or need a quote? Fill out the form below and we'll get back to you as soon as possible.</p>
                </div>
                <form id="contactForm" class="ajax-form" action="include/handle_contact.php" method="POST">
                    <div class="form-messages mb-3"></div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject" name="subject" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg anim-btn">Send Message</button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class.col-lg-5">
                <div class="section-title text-start">
                    <h2>Contact Information</h2>
                    <p>You can also reach us through the following channels.</p>
                </div>
                <div class="contact-info">
                    <div class="d-flex align-items-start mb-4">
                        <div class="trust-icon fs-2 me-4"><i class="fas fa-map-marker-alt"></i></div>
                        <div>
                            <h5>Our Address</h5>
                            <p class="text-muted"><?php echo htmlspecialchars($address); ?></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <div class="trust-icon fs-2 me-4"><i class="fas fa-phone-alt"></i></div>
                        <div>
                            <h5>Phone</h5>
                            <p class="text-muted"><a href="tel:<?php echo htmlspecialchars($phone); ?>"><?php echo htmlspecialchars($phone); ?></a></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <div class="trust-icon fs-2 me-4"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h5>Email</h5>
                            <p class="text-muted"><a href="mailto:<?php echo htmlspecialchars($email); ?>"><?php echo htmlspecialchars($email); ?></a></p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-4">
                        <div class="trust-icon fs-2 me-4"><i class="fab fa-whatsapp"></i></div>
                        <div>
                            <h5>WhatsApp</h5>
                            <p class="text-muted"><a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $whatsapp); ?>" target="_blank"><?php echo htmlspecialchars($whatsapp); ?></a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Map -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="section-title">
                    <h2>Find Us On Map</h2>
                </div>
                <div class="map-responsive" style="overflow:hidden; padding-bottom:56.25%; position:relative; height:0;">
                    <iframe src="<?php echo htmlspecialchars($map_url); ?>"
                            width="100%" height="450" style="border:0; position: absolute; left: 0; top: 0; height: 100%; width: 100%;"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <p class="text-muted mt-2">
                    Note: If the map doesn't load, it might be because the Google Maps API key is missing or invalid.
                    Please add your API key in the contact.php file.
                </p>
            </div>
        </div>
    </div>
</section>

<?php
$conn->close();
include 'include/footer.php';
?>
