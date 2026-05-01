<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function login($username, $password) {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Please fill all fields'];
        }
        
        $user = $this->userModel->findByUsername($username);
        
        if (!$user) {
            $user = $this->userModel->findByEmail($username);
        }
        
        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            if ($user['status'] !== 'active') {
                return ['success' => false, 'message' => 'Your account is inactive. Please contact administrator.'];
            }
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['login_time'] = time();
            
            return [
                'success' => true, 
                'message' => 'Login successful', 
                'user_type' => $user['user_type']
            ];
        }
        
        return ['success' => false, 'message' => 'Invalid username/email or password'];
    }
    
       public function register($data) {

    if (
        empty($data['full_name']) ||
        empty($data['username']) ||
        empty($data['email']) ||
        empty($data['password'])
    ) {
        return ['success' => false, 'message' => 'All fields are required'];
    }

    // ✅ FIXED (match DB values exactly)
    $user_type = $data['user_type'] ?? 'user';

    // 🔐 Admin Secret Key Check
    if ($user_type === 'admin') {
        if (empty($data['secret_key']) || $data['secret_key'] !== ADMIN_SECRET_KEY) {
            return ['success' => false, 'message' => 'Invalid admin secret key'];
        }
    }

    // ✅ IMPORTANT: pass user_type into data
    $data['user_type'] = $user_type;

    // ✅ CALL CORRECT METHOD
    $userId = $this->userModel->create($data);

    if ($userId) {
        return ['success' => true, 'message' => 'Registration successful'];
    } else {
        return ['success' => false, 'message' => 'Registration failed'];
    }
}
    public function logout() {
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function getUserInfo() {
        if ($this->isLoggedIn()) {
            return $this->userModel->findById($_SESSION['user_id']);
        }
        return null;
    }
}
?>