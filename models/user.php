<?php
// models/User.php
require_once __DIR__ . '/../database.php';

class User {
    private $db;
    
    public function __construct() {
        global $db;
        $this->db = $db;
    }
    
    public function create($data) {
        $username = $this->db->real_escape_string($data['username']);
        $email = $this->db->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $full_name = $this->db->real_escape_string($data['full_name']);
        $user_type = isset($data['user_type']) ? $this->db->real_escape_string($data['user_type']) : 'user';
        
        $sql = "INSERT INTO users (username, email, password, full_name, user_type, status) 
                VALUES ('$username', '$email', '$password', '$full_name', '$user_type', 'active')";
        
        if ($this->db->query($sql)) {
            return $this->db->insert_id;
        } else {
            error_log("User creation error: " . $this->db->error);
            return false;
        }
    }

    public function getAllUsers() {
    $sql = "SELECT * FROM users ORDER BY created_at DESC";
    $result = $this->db->query($sql);

    $users = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
    }

    return $users;
}
    
    public function findByUsername($username) {
        $username = $this->db->real_escape_string($username);
        $sql = "SELECT * FROM users WHERE username = '$username'";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function findByEmail($email) {
        $email = $this->db->real_escape_string($email);
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function findById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM users WHERE id = $id";
        $result = $this->db->query($sql);
        
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    public function verifyPassword($plain_password, $hashed_password) {
        return password_verify($plain_password, $hashed_password);
    }
}
?>