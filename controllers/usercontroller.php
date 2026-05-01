<?php
// controllers/UserController.php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../database.php';

class UserController {
    private $userModel;
    private $db;
    
    public function __construct() {
        $this->userModel = new User();
        global $db;
        $this->db = $db;
    }
    
    public function getAllUsers() {
        return $this->userModel->getAllUsers();
    }
    
    public function getDashboardStats() {
        $stats = [];
        
        // Total species count
        $result = $this->db->query("SELECT COUNT(*) as count FROM wildlife_species");
        $stats['total_species'] = $result->fetch_assoc()['count'];
        
        // Total habitat reports
        $result = $this->db->query("SELECT COUNT(*) as count FROM habitat_reports");
        $stats['total_reports'] = $result->fetch_assoc()['count'];
        
        // Total forest areas
        $result = $this->db->query("SELECT COUNT(*) as count FROM forest_areas");
        $stats['total_forest_areas'] = $result->fetch_assoc()['count'];
        
        // Recent habitat reports
        $result = $this->db->query("SELECT hr.*, u.username FROM habitat_reports hr 
                                   JOIN users u ON hr.user_id = u.id 
                                   ORDER BY hr.created_at DESC LIMIT 5");
        $stats['recent_reports'] = [];
        while ($row = $result->fetch_assoc()) {
            $stats['recent_reports'][] = $row;
        }
        
        return $stats;
    }
    
    public function getForestStats() {
        $stats = [];
        
        // Total forest areas
        $result = $this->db->query("SELECT COUNT(*) as count FROM forest_areas");
        $stats['total_forests'] = $result->fetch_assoc()['count'];
        
        // Total patrol logs
        $result = $this->db->query("SELECT COUNT(*) as count FROM patrol_logs");
        $stats['total_patrols'] = $result->fetch_assoc()['count'];
        
        // Recent patrol logs
        $result = $this->db->query("SELECT pl.*, fa.area_name, u.username 
                                   FROM patrol_logs pl 
                                   JOIN forest_areas fa ON pl.forest_area_id = fa.id 
                                   JOIN users u ON pl.officer_id = u.id 
                                   ORDER BY pl.created_at DESC LIMIT 5");
        $stats['recent_patrols'] = [];
        while ($row = $result->fetch_assoc()) {
            $stats['recent_patrols'][] = $row;
        }
        
        return $stats;
    }
}
?>