<?php
$page_title = 'Site Settings';
include 'admin_header.php';
require_once '../include/db_connect.php';
require_once '../include/permission_middleware.php';

$conn = get_db_connection();

// Fetch all site settings
$settings_res = $conn->query("SELECT setting_key, setting_value FROM site_settings");
$settings = [];
while ($row = $settings_res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="container-fluid">
    <h1 class="mt-4">Site Settings</h1>
    <p>Manage various configurations for your website, including contact information and global toggles.</p>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-cog me-2"></i>General Settings
        </div>
        <div class="card-body">
            <form action="handle_settings.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="mb-3">
                    <label for="site_title" class="form-label">Site Title</label>
                    <input type="text" class="form-control" id="site_title" name="site_title" value="<?php echo htmlspecialchars($settings['site_title'] ?? ''); ?>" required <?php echo is_admin() ? '' : 'readonly'; ?>>
                </div>
                <div class="mb-3">
                    <label for="site_description" class="form-label">Site Description</label>
                    <textarea class="form-control" id="site_description" name="site_description" rows="3" required <?php echo is_admin() ? '' : 'readonly'; ?>><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                                            <label for="contact_email" class="form-label">Contact Email</label>
                                            <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>" <?php echo is_admin() ? '' : 'readonly'; ?>>                    </div>
                    <div class="col-md-6 mb-3">
                                            <label for="contact_phone" class="form-label">Contact Phone</label>
                                            <input type="tel" class="form-control" id="contact_phone" name="contact_phone" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>" <?php echo is_admin() ? '' : 'readonly'; ?>>                    </div>
                </div>
                <div class="mb-3">
                    <label for="contact_whatsapp" class="form-label">WhatsApp Number (with country code)</label>
                    <input type="text" class="form-control" id="contact_whatsapp" name="contact_whatsapp" value="<?php echo htmlspecialchars($settings['contact_whatsapp'] ?? ''); ?>" <?php echo is_admin() ? '' : 'readonly'; ?>>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">Address</label>
                    <textarea class="form-control" id="address" name="address" rows="2" <?php echo is_admin() ? '' : 'readonly'; ?>><?php echo htmlspecialchars($settings['address'] ?? ''); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="google_map_url" class="form-label">Google Map Embed URL</label>
                    <input type="text" class="form-control" id="google_map_url" name="google_map_url" value="<?php echo htmlspecialchars($settings['google_map_url'] ?? ''); ?>" <?php echo is_admin() ? '' : 'readonly'; ?>>
                    <div class="form-text">From the Google Maps embed code, copy and paste only the URL from the <strong>src="..."</strong> attribute.</div>
                </div>

                <?php if (is_admin()): ?>
                <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'admin_footer.php';
?>
