<?php
// config.php - Configuration file
session_start();
define('ADMIN_SECRET_KEY', 'Wild');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'wildlife_habitat');

// Application configuration
define('APP_NAME', 'Wildlife Habitat Management System');
define('APP_URL', 'http://localhost/wildlifehabitat');
define('TIMEZONE', 'Asia/Kolkata');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Upload configuration
define('MAX_FILE_SIZE', 5242880); // 5MB
?>