<?php
$page_title = 'Our Gallery - See Our Work';
$page_description = 'Explore the Maa Tara Store gallery to see photos of our shop, our expert workmanship, before and after project images, and examples of our high-quality glass and hardware products.';
$page_keywords = 'gallery, glass work, hardware projects, shop photos, work samples, before and after';
require_once 'include/db_connect.php';

// Fetch gallery images from the database
function get_gallery_images($category = null) {
    $conn = get_db_connection();
    $sql = "SELECT * FROM gallery";
    if ($category) {
        $sql .= " WHERE category = ?";
    }
    $sql .= " ORDER BY uploaded_at DESC";
    
    $stmt = $conn->prepare($sql);
    if ($category) {
        $stmt->bind_param('s', $category);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $images = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    
    return $images;
}

// Get filter parameter
$selected_category = $_GET['category'] ?? null;

// Adjust category from URL to match DB if needed (e.g., 'all' to null)
$db_category = ($selected_category && $selected_category !== 'all') ? $selected_category : null;
$images = get_gallery_images($db_category);

// Fetch categories for the filter buttons
$conn_category = get_db_connection();
$category_result = $conn_category->query("SELECT DISTINCT category FROM gallery ORDER BY category ASC");
$categories = $category_result->fetch_all(MYSQLI_ASSOC);
$conn_category->close();

include 'include/header.php';
?>

<!-- Page Header -->
<section class="page-header text-center text-white">
    <div class="container hero-overlay" style="border-radius: 15px; padding: 40px;">
        <h1 class="display-4 fw-bold">Our Gallery</h1>
        <p class="lead">A Glimpse Into Our World of Glass and Hardware</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="gallery-section section-padding">
    <div class="container">
        <!-- Filter Buttons -->
        <div class="row">
            <div class="col-12 text-center mb-5">
                <div class="btn-group" role="group" aria-label="Gallery Filters">
                    <a href="gallery.php?category=all" class="btn <?php echo !$selected_category || $selected_category === 'all' ? 'btn-primary' : 'btn-outline-primary'; ?>">All</a>
                    <?php foreach ($categories as $cat): ?>
                        <a href="gallery.php?category=<?php echo urlencode($cat['category']); ?>" class="btn <?php echo $selected_category === $cat['category'] ? 'btn-primary' : 'btn-outline-primary'; ?>">
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="row g-4">
            <?php if (empty($images)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        There are no images in this category yet. Please check back later.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($images as $image): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100">
                             <a href="<?php echo BASE_URL . htmlspecialchars($image['image_path']); ?>" data-bs-toggle="modal" data-bs-target="#imageModal" data-bs-image="<?php echo BASE_URL . htmlspecialchars($image['image_path']); ?>" data-bs-caption="<?php echo htmlspecialchars($image['caption']); ?>">
                                <img src="<?php echo BASE_URL . htmlspecialchars($image['image_path']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($image['caption']); ?>" style="height: 250px; object-fit: cover;">
                            </a>
                            <div class="card-body">
                                <h6 class="card-title"><?php echo htmlspecialchars($image['caption']); ?></h6>
                                <p class="card-text text-muted small"><?php echo htmlspecialchars($image['category']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="imageModalLabel">Gallery View</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="" class="img-fluid rounded" id="modalImage" alt="Gallery Image">
        <p class="mt-3" id="modalCaption"></p>
      </div>
    </div>
  </div>
</div>

<?php
include 'include/footer.php';
?>

<script>
// JavaScript to handle the modal content update
document.addEventListener('DOMContentLoaded', function () {
    var imageModal = document.getElementById('imageModal');
    imageModal.addEventListener('show.bs.modal', function (event) {
        // Button that triggered the modal
        var button = event.relatedTarget;
        // Extract info from data-bs-* attributes
        var imageUrl = button.getAttribute('data-bs-image');
        var imageCaption = button.getAttribute('data-bs-caption');
        
        // Update the modal's content
        var modalImage = imageModal.querySelector('#modalImage');
        var modalCaption = imageModal.querySelector('#modalCaption');
        var modalTitle = imageModal.querySelector('.modal-title');
        
        modalImage.src = imageUrl;
        modalImage.alt = imageCaption;
        modalCaption.textContent = imageCaption;
        modalTitle.textContent = imageCaption || 'Gallery View';
    });
});
</script>
