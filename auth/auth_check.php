<?php
// auth/auth_check.php - Authentication check and verification utility
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../models/User.php';

class AuthCheck {
    private $userModel;
    private $db;
    
    public function __construct() {
        global $db;
        $this->db = $db;
        $this->userModel = new User();
    }
    
    /**
     * Check if user is authenticated
     */
    public function isAuthenticated() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Check if session is valid and not expired
     */
    public function isSessionValid() {
        if (!$this->isAuthenticated()) {
            return false;
        }
        
        // Check if session has exceeded max lifetime (8 hours)
        $maxLifetime = 28800; // 8 hours in seconds
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $maxLifetime)) {
            $this->destroySession();
            return false;
        }
        
        // Update last activity time
        $_SESSION['last_activity'] = time();
        return true;
    }
    
    /**
     * Verify user exists in database
     */
    public function verifyUserExists() {
        if (!$this->isAuthenticated()) {
            return false;
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        if (!$user || $user['status'] !== 'active') {
            $this->destroySession();
            return false;
        }
        
        // Sync session data with database
        $_SESSION['user_type'] = $user['user_type'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        
        return true;
    }
    
    /**
     * Check if user has specific role
     */
    public function hasRole($role) {
        if (!$this->isAuthenticated()) {
            return false;
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        return $user && $user['user_type'] === $role && $user['status'] === 'active';
    }
    
    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole($roles) {
        foreach ((array)$roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Require authentication - redirect if not authenticated
     */
    public function requireAuth() {
        if (!$this->isAuthenticated() || !$this->verifyUserExists()) {
            $_SESSION['error_message'] = 'Please login to access this page';
            header('Location: /wildlifehabitat/auth/login.php');
            exit();
        }
    }
    
    /**
     * Require specific role - redirect if not authorized
     */
    public function requireRole($role) {
        $this->requireAuth();
        
        if (!$this->hasRole($role)) {
            $_SESSION['error_message'] = 'You do not have permission to access this page';
            header('Location: /wildlifehabitat/index.php');
            exit();
        }
    }
    
    /**
     * Require any of the specified roles
     */
    public function requireAnyRole($roles) {
        $this->requireAuth();
        
        if (!$this->hasAnyRole($roles)) {
            $_SESSION['error_message'] = 'You do not have permission to access this page';
            header('Location: /wildlifehabitat/index.php');
            exit();
        }
    }
    
    /**
     * Get current authenticated user
     */
    public function getCurrentUser() {
        if (!$this->isAuthenticated()) {
            return null;
        }
        
        return $this->userModel->findById($_SESSION['user_id']);
    }
    
    /**
     * Get user's dashboard URL based on role
     */
    public function getDashboardUrl() {
        if (!$this->isAuthenticated()) {
            return '/wildlifehabitat/auth/login.php';
        }
        
        $user = $this->getCurrentUser();
        if (!$user) {
            return '/wildlifehabitat/auth/login.php';
        }
        
        switch ($user['user_type']) {
            case 'admin':
                return '/wildlifehabitat/dashboards/admin_dashboard.php';
            case 'forest_officer':
                return '/wildlifehabitat/dashboards/forest_dashboard.php';
            default:
                return '/wildlifehabitat/dashboards/user_dashboard.php';
        }
    }
    
    /**
     * Destroy session
     */
    public function destroySession() {
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    /**
     * Log login attempt
     */
    public function logLoginAttempt($username, $success, $ip_address = null) {
        $ip = $ip_address ?? $_SERVER['REMOTE_ADDR'];
        $status = $success ? 'success' : 'failed';
        $log_entry = date('Y-m-d H:i:s') . " - User: {$username} - Status: {$status} - IP: {$ip}\n";
        
        $log_file = __DIR__ . '/../logs/login_attempts.log';
        file_put_contents($log_file, $log_entry, FILE_APPEND);
    }
    
    /**
     * Check for multiple failed login attempts
     */
    public function checkFailedAttempts($username, $maxAttempts = 5, $timeWindow = 900) {
        $log_file = __DIR__ . '/../logs/login_attempts.log';
        
        if (!file_exists($log_file)) {
            return false;
        }
        
        $logs = file($log_file);
        $attempts = 0;
        $timeWindowAgo = time() - $timeWindow;
        
        foreach ($logs as $log) {
            if (strpos($log, "User: {$username}") !== false && strpos($log, "Status: failed") !== false) {
                preg_match('/(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})/', $log, $matches);
                if (!empty($matches)) {
                    $logTime = strtotime($matches[1]);
                    if ($logTime > $timeWindowAgo) {
                        $attempts++;
                    }
                }
            }
        }
        
        return $attempts >= $maxAttempts;
    }
    
    /**
     * Generate CSRF token
     */
    public function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Verify CSRF token
     */
    public function verifyCSRFToken($token) {
        if (!isset($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Get user permissions
     */
    public function getUserPermissions() {
        $user = $this->getCurrentUser();
        if (!$user) {
            return [];
        }
        
        $permissions = [
            'view_reports' => true,
            'submit_reports' => false,
            'manage_users' => false,
            'manage_forests' => false,
            'view_patrols' => false,
            'submit_patrols' => false,
        ];
        
        switch ($user['user_type']) {
            case 'admin':
                $permissions = array_fill_keys(array_keys($permissions), true);
                break;
            case 'forest_officer':
                $permissions['submit_reports'] = true;
                $permissions['view_patrols'] = true;
                $permissions['submit_patrols'] = true;
                break;
            default:
                $permissions['submit_reports'] = true;
        }
        
        return $permissions;
    }
    
    /**
     * Check session health
     */
    public function checkSessionHealth() {
        $issues = [];
        
        if (!$this->isAuthenticated()) {
            $issues[] = 'User not authenticated';
        }
        
        if (!$this->isSessionValid()) {
            $issues[] = 'Session expired';
        }
        
        if (!$this->verifyUserExists()) {
            $issues[] = 'User not found in database';
        }
        
        return [
            'healthy' => empty($issues),
            'issues' => $issues
        ];
    }
}

// Initialize auth check instance
$auth = new AuthCheck();

// Auto-check session health on every request (optional)
if ($auth->isAuthenticated()) {
    $sessionHealth = $auth->checkSessionHealth();
    if (!$sessionHealth['healthy']) {
        $auth->destroySession();
        header('Location: /wildlifehabitat/auth/login.php');
        exit();
    }
}

// Global helper functions
function is_logged_in() {
    global $auth;
    return $auth->isAuthenticated();
}

function current_user() {
    global $auth;
    return $auth->getCurrentUser();
}

function require_login() {
    global $auth;
    $auth->requireAuth();
}

function require_role($role) {
    global $auth;
    $auth->requireRole($role);
}

function user_can($permission) {
    global $auth;
    $permissions = $auth->getUserPermissions();
    return $permissions[$permission] ?? false;
}

function get_dashboard_url() {
    global $auth;
    return $auth->getDashboardUrl();
}

function csrf_token() {
    global $auth;
    return $auth->generateCSRFToken();
}

function verify_csrf($token) {
    global $auth;
    return $auth->verifyCSRFToken($token);
}
?>