<?php
// index.php - Home page
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/header.php';
?>

<div class="hero" style="text-align: center; padding: 60px 20px;">
    <h1 style="font-size: 48px; color: white; margin-bottom: 20px;">Welcome to Wildlife Habitat Management System</h1>
    <p style="font-size: 20px; color: white; margin-bottom: 30px;">Protecting wildlife and preserving natural habitats for future generations</p>
    
    <?php if (!isAuthenticated()): ?>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="auth/login.php" class="btn btn-primary" style="background: white; color: #27ae60;">Login</a>
            <a href="auth/register.php" class="btn" style="background: #27ae60; color: white;">Register</a>
        </div>
    <?php else: ?>
        <div>
            <a href="/wildlifehabitat/dashboards/<?php echo $_SESSION['user_type']; ?>_dashboard.php" class="btn btn-primary" style="background: white; color: #27ae60;">
                Go to Dashboard
            </a>
        </div>
    <?php endif; ?>
</div>

<div class="stats-grid" style="margin-top: 40px;">
    <div class="stat-card">
        <h3>Wildlife Species</h3>
        <div class="number">100+</div>
    </div>
    <div class="stat-card">
        <h3>Protected Areas</h3>
        <div class="number">50+</div>
    </div>
    <div class="stat-card">
        <h3>Active Rangers</h3>
        <div class="number">200+</div>
    </div>
    <div class="stat-card">
        <h3>Reports Submitted</h3>
        <div class="number">1000+</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Our Mission</h2>
    </div>
    <p style="line-height: 1.6;">To conserve wildlife and their habitats through scientific management, community participation, and sustainable practices. We strive to protect endangered species, restore degraded ecosystems, and promote coexistence between humans and wildlife.</p>
</div>

<div class="card">
    <div class="card-header">
        <h2>Key Features</h2>
    </div>
    <ul style="list-style: none; padding: 0;">
        <li style="padding: 10px 0;">✓ Habitat Monitoring & Reporting</li>
        <li style="padding: 10px 0;">✓ Wildlife Species Database</li>
        <li style="padding: 10px 0;">✓ Forest Area Management</li>
        <li style="padding: 10px 0;">✓ Patrol Log Tracking</li>
        <li style="padding: 10px 0;">✓ Conservation Status Updates</li>
    </ul>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>