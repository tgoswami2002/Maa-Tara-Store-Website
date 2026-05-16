<?php
$page_title = 'Manage Gallery';
require_once '../include/db_connect.php'; // DB connection needed for upload/delete logic
require_once '../include/permission_middleware.php'; // Include permission middleware

$conn = get_db_connection();
$action = $_GET['action'] ?? null;
$image_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// --- Handle Image Upload ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    // Only allow admins to upload images
    if (!is_admin()) {
        $_SESSION['error_message'] = "You do not have permission to upload images.";
        header("Location: manage_gallery.php");
        exit;
    }
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $caption = trim($_POST['caption'] ?? '');
        $category = trim($_POST['category'] ?? 'General');
        $image = $_FILES['image'] ?? null;

        if ($image && $image['error'] == UPLOAD_ERR_OK) {
            if ($image['size'] > MAX_FILE_SIZE) {
                $_SESSION['error_message'] = 'File is too large. Maximum size is 5MB.';
            } elseif (!in_array($image['type'], ALLOWED_IMAGE_TYPES)) {
                $_SESSION['error_message'] = 'Invalid file type. Only JPG, PNG, GIF, and WEBP are allowed.';
            } else {
                $clean_filename = preg_replace('/[^A-Za-z0-9\._-]/', '', basename($image['name']));
                $file_extension = pathinfo($clean_filename, PATHINFO_EXTENSION);
                $unique_filename = uniqid('gallery_', true) . '.' . $file_extension;
                $upload_dir = '../uploads/gallery/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                $destination = $upload_dir . $unique_filename;

                if (move_uploaded_file($image['tmp_name'], $destination)) {
                    $image_path_for_db = 'uploads/gallery/' . $unique_filename;
                    $sql = "INSERT INTO gallery (image_path, caption, category) VALUES (?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("sss", $image_path_for_db, $caption, $category);
                    if ($stmt->execute()) {
                        $_SESSION['success_message'] = 'Image uploaded successfully!';
                    } else {
                        $_SESSION['error_message'] = 'Database error: ' . $stmt->error;
                    }
                    $stmt->close();
                } else {
                    $_SESSION['error_message'] = 'Failed to move uploaded file.';
                }
            }
        } else {
            $_SESSION['error_message'] = 'Image file is required.';
        }
        $conn->close(); // Close connection after upload
        header("Location: manage_gallery.php");
        exit;
    }
}

// --- Handle Delete Action ---
if ($action == 'delete' && $image_id > 0) {
    if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
        die('Invalid CSRF token');
    }
    unset($_SESSION['csrf_token']); // Consume token
    $stmt = $conn->prepare("SELECT image_path FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $image_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $img = $result->fetch_assoc();
        $image_file = '../' . $img['image_path'];
        // Security: Ensure the file is within the uploads directory
        if (strpos(realpath($image_file), realpath('../uploads/gallery/')) === 0 && file_exists($image_file)) {
            unlink($image_file);
        }
    }
    $stmt->close();
    
    $delete_stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $delete_stmt->bind_param("i", $image_id);
    if ($delete_stmt->execute()) {
        $_SESSION['success_message'] = "Image deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting image.";
    }
    $delete_stmt->close();
    $conn->close(); // Close connection after delete
    header("Location: manage_gallery.php");
    exit;
}

include 'admin_header.php'; // Now this is included after possible redirection

$gallery_images = $conn->query("SELECT * FROM gallery ORDER BY uploaded_at DESC")->fetch_all(MYSQLI_ASSOC);
$categories = $conn->query("SELECT DISTINCT category FROM gallery ORDER BY category ASC")->fetch_all(MYSQLI_ASSOC);

// Close connection before including footer
$conn->close();
?>
?>

<div class="container-fluid">
    <h1 class="mt-4">Manage Gallery</h1>
    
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

    <!-- Upload Form -->
    <?php if (is_admin()): ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-upload me-2"></i>Upload New Image</div>
        <div class="card-body">
            <form action="manage_gallery.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="image" class="form-label">Image File</label>
                        <input type="file" class="form-control" id="image" name="image" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="caption" class="form-label">Caption</label>
                        <input type="text" class="form-control" id="caption" name="caption" placeholder="e.g., 'Custom Mirror Installation'">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="category" class="form-label">Category</label>
                        <input list="category-list" class="form-control" id="category" name="category" placeholder="e.g., 'Work Samples'" required>
                        <datalist id="category-list">
                            <?php foreach ($categories as $cat) echo '<option value="' . htmlspecialchars($cat['category']) . '">'; ?>
                        </datalist>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Upload Image</button>
            </form>
        </div>
    </div>
    <?php endif; ?>



    <!-- Gallery Grid -->
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-images me-2"></i>Existing Gallery Images</div>
        <div class="card-body">
            <div class="row g-3">
                <?php if (empty($gallery_images)): ?>
                    <div class="col-12"><p class="text-center">No images in the gallery yet.</p></div>
                <?php else: ?>
                    <?php foreach ($gallery_images as $image): ?>
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100">
                                <img src="../<?php echo htmlspecialchars($image['image_path']); ?>" class="card-img-top" style="height: 180px; object-fit: cover;" alt="<?php echo htmlspecialchars($image['caption']); ?>">
                                <div class="card-body">
                                    <p class="card-text small"><?php echo htmlspecialchars($image['caption']); ?></p>
                                    <p class="card-text text-muted small">Category: <?php echo htmlspecialchars($image['category']); ?></p>
                                </div>
                                <div class="card-footer text-center">
                                    <?php if (is_admin()): ?>
                                    <a href="manage_gallery.php?action=delete&id=<?php echo $image['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'admin_footer.php'; ?>
