<?php
// routes/web.php - Simple routing configuration
$request_uri = $_SERVER['REQUEST_URI'];
$script_name = $_SERVER['SCRIPT_NAME'];

// Remove the project base path
$base_path = '/wildlifehabitat';
$route = str_replace($base_path, '', $request_uri);
$route = parse_url($route, PHP_URL_PATH);

// Route definitions
$routes = [
    '/' => '/index.php',
    '/home' => '/index.php',
    '/login' => '/auth/login.php',
    '/register' => '/auth/register.php',
    '/logout' => '/auth/logout.php',
    '/dashboard' => '/dashboards/user_dashboard.php',
    '/admin' => '/dashboards/admin_dashboard.php',
    '/forest' => '/dashboards/forest_dashboard.php',
];

// Check if route exists
if (array_key_exists($route, $routes)) {
    require_once __DIR__ . '/..' . $routes[$route];
} else {
    // Default to index.php for 404
    http_response_code(404);
    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>The page you are looking for does not exist.</p>";
    echo "<a href='/wildlifehabitat/'>Go to Home</a>";
}
?>