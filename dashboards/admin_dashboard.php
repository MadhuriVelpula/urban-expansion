<?php
// dashboards/admin_dashboard.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../controllers/UserController.php';

requireRole('admin');

$userController = new UserController();
$stats = $userController->getDashboardStats();
$users = $userController->getAllUsers();

// Handle user status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $user_id = (int)$_POST['user_id'];
    $status = $db->real_escape_string($_POST['status']);
    
    $sql = "UPDATE users SET status = '$status' WHERE id = $user_id";
    if ($db->query($sql)) {
        $success = "User status updated successfully!";
        header("Refresh:0");
    } else {
        $error = "Error updating user status";
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 style="color: white; margin-bottom: 20px;">Admin Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Users</h3>
        <div class="number"><?php echo count($users); ?></div>
    </div>
    <div class="stat-card">
        <h3>Total Species</h3>
        <div class="number"><?php echo $stats['total_species']; ?></div>
    </div>
    <div class="stat-card">
        <h3>Total Reports</h3>
        <div class="number"><?php echo $stats['total_reports']; ?></div>
    </div>
    <div class="stat-card">
        <h3>Forest Areas</h3>
        <div class="number"><?php echo $stats['total_forest_areas']; ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>User Management</h2>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>User Type</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo ucfirst(str_replace('_', ' ', $user['user_type'])); ?></td>
                    <td>
                        <span style="color: <?php echo $user['status'] == 'active' ? '#27ae60' : '#e74c3c'; ?>">
                            <?php echo ucfirst($user['status']); ?>
                        </span>
                    </td>
                    <td>
                        <form method="POST" style="display: inline-block;">
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                            <select name="status" onchange="this.form.submit()">
                                <option value="active" <?php echo $user['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo $user['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                            <input type="hidden" name="update_status" value="1">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <div class="card-header">
        <h2>System Statistics</h2>
    </div>
    <div style="padding: 20px;">
        <h3>Recent Reports</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Condition</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stats['recent_reports'] as $report): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['username']); ?></td>
                        <td><?php echo htmlspecialchars($report['location']); ?></td>
                        <td><?php echo $report['report_date']; ?></td>
                        <td><?php echo ucfirst($report['habitat_condition']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>