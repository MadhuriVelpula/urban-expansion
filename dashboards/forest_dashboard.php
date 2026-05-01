<?php
// dashboards/forest_dashboard.php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../controllers/UserController.php';

requireRole('forest_officer');

$userController = new UserController();
$stats = $userController->getForestStats();

// Get forest areas
$forests = $db->query("SELECT * FROM forest_areas ORDER BY area_name");

// Handle patrol log submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_patrol'])) {
    $forest_area_id = (int)$_POST['forest_area_id'];
    $patrol_date = $db->real_escape_string($_POST['patrol_date']);
    $distance_covered = (float)$_POST['distance_covered'];
    $observations = $db->real_escape_string($_POST['observations']);
    $wildlife_sightings = $db->real_escape_string($_POST['wildlife_sightings']);
    $issues_found = $db->real_escape_string($_POST['issues_found']);
    
    $sql = "INSERT INTO patrol_logs (forest_area_id, officer_id, patrol_date, distance_covered, observations, wildlife_sightings, issues_found) 
            VALUES ($forest_area_id, {$_SESSION['user_id']}, '$patrol_date', $distance_covered, '$observations', '$wildlife_sightings', '$issues_found')";
    
    if ($db->query($sql)) {
        $success = "Patrol log submitted successfully!";
    } else {
        $error = "Error submitting patrol log: " . $db->error;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<h1 style="color: white; margin-bottom: 20px;">Forest Officer Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Forest Areas</h3>
        <div class="number"><?php echo $stats['total_forests']; ?></div>
    </div>
    <div class="stat-card">
        <h3>Patrol Logs</h3>
        <div class="number"><?php echo $stats['total_patrols']; ?></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Submit Patrol Log</h2>
    </div>
    
    <?php if (isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="">
        <div class="form-group">
            <label for="forest_area_id">Forest Area</label>
            <select id="forest_area_id" name="forest_area_id" required>
                <option value="">Select Forest Area</option>
                <?php while ($forest = $forests->fetch_assoc()): ?>
                    <option value="<?php echo $forest['id']; ?>">
                        <?php echo htmlspecialchars($forest['area_name']); ?> (<?php echo $forest['location']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="patrol_date">Patrol Date</label>
            <input type="date" id="patrol_date" name="patrol_date" required>
        </div>
        
        <div class="form-group">
            <label for="distance_covered">Distance Covered (km)</label>
            <input type="number" step="0.01" id="distance_covered" name="distance_covered" required>
        </div>
        
        <div class="form-group">
            <label for="observations">Observations</label>
            <textarea id="observations" name="observations" rows="4" required></textarea>
        </div>
        
        <div class="form-group">
            <label for="wildlife_sightings">Wildlife Sightings</label>
            <textarea id="wildlife_sightings" name="wildlife_sightings" rows="3" placeholder="List any wildlife species spotted"></textarea>
        </div>
        
        <div class="form-group">
            <label for="issues_found">Issues Found</label>
            <textarea id="issues_found" name="issues_found" rows="3" placeholder="Any illegal activities, habitat damage, etc."></textarea>
        </div>
        
        <button type="submit" name="submit_patrol" class="btn btn-primary">Submit Patrol Log</button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h2>Recent Patrol Logs</h2>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>Forest Area</th>
                <th>Patrol Date</th>
                <th>Distance (km)</th>
                <th>Observations</th>
                <th>Sightings</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($stats['recent_patrols'])): ?>
                <?php foreach ($stats['recent_patrols'] as $patrol): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($patrol['area_name']); ?></td>
                        <td><?php echo $patrol['patrol_date']; ?></td>
                        <td><?php echo $patrol['distance_covered']; ?></td>
                        <td><?php echo substr(htmlspecialchars($patrol['observations']), 0, 50); ?>...</td>
                        <td><?php echo substr(htmlspecialchars($patrol['wildlife_sightings']), 0, 50); ?>...</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align: center;">No patrol logs found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>