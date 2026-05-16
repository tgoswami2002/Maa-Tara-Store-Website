<?php
$page_title = 'Manage Customers';
include 'admin_header.php';
require_once '../include/db_connect.php';

$conn = get_db_connection();

// Fetch all users
$users_res = $conn->query("SELECT id, name, email, phone, created_at FROM users ORDER BY created_at DESC");
$users = $users_res->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid">
    <h1 class="mt-4">Manage Customers</h1>
    <p>This page provides a list of all registered customers on the website.</p>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-2"></i>All Registered Customers
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Registration Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="6" class="text-center">No customers have registered yet.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><a href="mailto:<?php echo htmlspecialchars($user['email']); ?>"><?php echo htmlspecialchars($user['email']); ?></a></td>
                                    <td><a href="tel:<?php echo htmlspecialchars($user['phone']); ?>"><?php echo htmlspecialchars($user['phone']); ?></a></td>
                                    <td><?php echo date("d M Y", strtotime($user['created_at'])); ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-secondary" disabled>No Actions</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <p class="small text-muted mb-0">Customer editing and deletion are disabled for data integrity. Contact a developer for manual changes if necessary.</p>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'admin_footer.php';
?>
