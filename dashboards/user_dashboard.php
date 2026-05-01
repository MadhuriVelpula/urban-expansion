<?php
// dashboards/user_dashboard.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../controllers/UserController.php';

requireAuth();

if (getUserType() !== 'user') {
    header('Location: /wildlifehabitat/');
    exit();
}

$userController = new UserController();
$stats = $userController->getDashboardStats();

// Handle report submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $location = $db->real_escape_string($_POST['location']);
    $report_date = $db->real_escape_string($_POST['report_date']);
    $habitat_condition = $db->real_escape_string($_POST['habitat_condition']);
    $observations = $db->real_escape_string($_POST['observations']);
    $threats = $db->real_escape_string($_POST['threats']);
    $suggestions = $db->real_escape_string($_POST['suggestions']);
    
    $sql = "INSERT INTO habitat_reports (user_id, location, report_date, habitat_condition, observations, threats, suggestions) 
            VALUES ('{$_SESSION['user_id']}', '$location', '$report_date', '$habitat_condition', '$observations', '$threats', '$suggestions')";
    
    if ($db->query($sql)) {
        $success = "Report submitted successfully!";
    } else {
        $error = "Error submitting report: " . $db->error;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 style="color: white; margin-bottom: 20px;">Welcome, <?php echo $_SESSION['full_name']; ?>!</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Species</h3>
        <div class="number"><?php echo $stats['total_species']; ?></div>
    </div>
    <div class="stat-card">
        <div class="number"><?php echo $stats['total_reports']; ?></div>
        <h3>Your Reports</h3>
    </div>
    <div class="stat-card">
        <h3>Forest Areas</h3>
        <div class="number"><?php echo $stats['total_forest_areas']; ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Submit Habitat Report</h2>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="location">Location</label>
            <input type="text" id="location" name="location" required>
        </div>
        
        <div class="form-group">
            <label for="report_date">Report Date</label>
            <input type="date" id="report_date" name="report_date" required>
        </div>
        
        <div class="form-group">
            <label for="habitat_condition">Habitat Condition</label>
            <select id="habitat_condition" name="habitat_condition" required>
                <option value="excellent">Excellent</option>
                <option value="good">Good</option>
                <option value="fair">Fair</option>
                <option value="poor">Poor</option>
                <option value="critical">Critical</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="observations">Observations</label>
            <textarea id="observations" name="observations" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="threats">Threats Identified</label>
            <textarea id="threats" name="threats" rows="3"></textarea>
        </div>
        
        <div class="form-group">
            <label for="suggestions">Suggestions</label>
            <textarea id="suggestions" name="suggestions" rows="3"></textarea>
        </div>
        
        <button type="submit" name="submit_report" class="btn btn-primary">Submit Report</button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2>Recent Habitat Reports</h2>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Location</th>
                <th>Report Date</th>
                <th>Condition</th>
                <th>Observations</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($stats['recent_reports'])): ?>
                <?php foreach ($stats['recent_reports'] as $report): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($report['location']); ?></td>
                        <td><?php echo $report['report_date']; ?></td>
                        <td><?php echo ucfirst($report['habitat_condition']); ?></td>
                        <td><?php echo substr(htmlspecialchars($report['observations']), 0, 50); ?>...</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center;">No reports found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>