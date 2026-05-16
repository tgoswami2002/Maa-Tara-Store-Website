<?php
$page_title = 'Manage Inquiries';
include 'admin_header.php';
require_once '../include/db_connect.php';

$conn = get_db_connection();
$action = $_GET['action'] ?? 'view_all';
$inquiry_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validate_csrf_token();
    if ($action == 'update_status' && $inquiry_id > 0) {
        $status = $_POST['status'] ?? 'Pending';
        $stmt = $conn->prepare("UPDATE inquiries SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $inquiry_id);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Inquiry status updated successfully.";
        } else {
            $_SESSION['error_message'] = "Error updating status.";
        }
        $stmt->close();
        $conn->close(); // Close connection after status update
        header("Location: manage_inquiries.php?action=view_one&id=" . $inquiry_id);
        exit;
    }
}

// Handle Delete Action
if ($action == 'delete' && $inquiry_id > 0) {
    if (!isset($_GET['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_GET['csrf_token'])) {
        die('Invalid CSRF token');
    }
    unset($_SESSION['csrf_token']); // Consume token
    // Also delete associated inquiry_items if any
    $conn->prepare("DELETE FROM inquiry_items WHERE inquiry_id = ?")->execute([$inquiry_id]);
    
    $stmt = $conn->prepare("DELETE FROM inquiries WHERE id = ?");
    $stmt->bind_param("i", $inquiry_id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Inquiry deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting inquiry.";
    }
    $stmt->close();
    $conn->close(); // Close connection after delete
    header("Location: manage_inquiries.php");
    exit;
}

// Ensure connection is closed after all operations if not already closed
register_shutdown_function(function() use ($conn) {
    if ($conn instanceof mysqli && $conn->ping()) {
        $conn->close();
    }
});?>

<div class="container-fluid">
    <h1 class="mt-4">Manage Inquiries</h1>
    
    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
        unset($_SESSION['error_message']);
    }
    
    // Detailed view for a single inquiry
    if ($action == 'view_one' && $inquiry_id > 0) {
        $stmt = $conn->prepare("SELECT * FROM inquiries WHERE id = ?");
        $stmt->bind_param("i", $inquiry_id);
        $stmt->execute();
        $inquiry = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($inquiry) {
        ?>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between">
                <span><i class="fas fa-eye me-1"></i>Viewing Inquiry #<?php echo $inquiry['id']; ?></span>
                <a href="manage_inquiries.php" class="btn btn-sm btn-secondary">Back to All Inquiries</a>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo htmlspecialchars($inquiry['name']); ?></p>
                <p><strong>Email:</strong> <a href="mailto:<?php echo htmlspecialchars($inquiry['email']); ?>"><?php echo htmlspecialchars($inquiry['email']); ?></a></p>
                <p><strong>Phone:</strong> <a href="tel:<?php echo htmlspecialchars($inquiry['phone']); ?>"><?php echo htmlspecialchars($inquiry['phone']); ?></a></p>
                <p><strong>Received On:</strong> <?php echo date("d M Y, h:i A", strtotime($inquiry['created_at'])); ?></p>
                <p><strong>Message:</strong></p>
                <div class="p-3 bg-light border rounded">
                    <?php echo nl2br(htmlspecialchars($inquiry['message'])); ?>
                </div>
                <hr>
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Current Status:</strong> <span class="badge bg-info"><?php echo htmlspecialchars($inquiry['status']); ?></span></p>
                    </div>
                    <div class="col-md-6">
                        <form action="manage_inquiries.php?action=update_status&id=<?php echo $inquiry['id']; ?>" method="POST" class="d-flex gap-2">
                            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                            <select name="status" class="form-select">
                                <option value="Pending" <?php if($inquiry['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                                <option value="Read" <?php if($inquiry['status'] == 'Read') echo 'selected'; ?>>Mark as Read</option>
                                <option value="Responded" <?php if($inquiry['status'] == 'Responded') echo 'selected'; ?>>Responded</option>
                                <option value="Closed" <?php if($inquiry['status'] == 'Closed') echo 'selected'; ?>>Closed</option>
                            </select>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
        } else {
            echo '<div class="alert alert-danger">Inquiry not found.</div>';
        }
    } else {
        // Default view: Table of all inquiries
        $inquiries_res = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");
        $inquiries = $inquiries_res->fetch_all(MYSQLI_ASSOC);
    ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-envelope-open-text me-2"></i>All Inquiries</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($inquiries)): ?>
                        <tr><td colspan="7" class="text-center">No inquiries found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($inquiries as $inquiry): ?>
                            <tr>
                                <td><?php echo $inquiry['id']; ?></td>
                                <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['phone']); ?></td>
                                <td><?php echo date("d M Y", strtotime($inquiry['created_at'])); ?></td>
                                <td><span class="badge bg-<?php echo $inquiry['status'] == 'Pending' ? 'warning' : ($inquiry['status'] == 'Responded' ? 'success' : 'secondary'); ?>"><?php echo htmlspecialchars($inquiry['status']); ?></span></td>
                                <td>
                                    <a href="manage_inquiries.php?action=view_one&id=<?php echo $inquiry['id']; ?>" class="btn btn-sm btn-info">View</a>
                                    <a href="manage_inquiries.php?action=delete&id=<?php echo $inquiry['id']; ?>&csrf_token=<?php echo generate_csrf_token(); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this inquiry?');"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php } ?>
</div>

<?php include 'admin_footer.php'; ?>
