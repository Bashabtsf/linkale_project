<?php
require_once __DIR__ . '/../config/database.php';

class AdminManager {
    private $conn;
    
    public function __construct() {
        $this->conn = getConnection();
    }
    
    // Get pending businesses for approval
    public function getPendingBusinesses() {
        $result = $this->conn->query("SELECT * FROM businesses WHERE is_approved = 0 ORDER BY created_at DESC");
        $businesses = [];
        
        while ($row = $result->fetch_assoc()) {
            $businesses[] = $row;
        }
        
        return $businesses;
    }
    
    // Approve business
    public function approveBusiness($business_id) {
        $stmt = $this->conn->prepare("UPDATE businesses SET is_approved = 1 WHERE id = ?");
        $stmt->bind_param("i", $business_id);
        return $stmt->execute();
    }
    
    // Reject business
    public function rejectBusiness($business_id) {
        $stmt = $this->conn->prepare("DELETE FROM businesses WHERE id = ?");
        $stmt->bind_param("i", $business_id);
        return $stmt->execute();
    }
    
    // Get pending deals
    public function getPendingDeals() {
        $result = $this->conn->query("
            SELECT d.*, b.business_name 
            FROM deals d 
            JOIN businesses b ON d.business_id = b.id 
            WHERE d.status = 'pending' 
            ORDER BY d.created_at DESC
        ");
        
        $deals = [];
        while ($row = $result->fetch_assoc()) {
            $deals[] = $row;
        }
        
        return $deals;
    }
    
    // Get all users
    public function getAllUsers() {
        $result = $this->conn->query("SELECT id, email, full_name, created_at FROM users ORDER BY created_at DESC");
        $users = [];
        
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        
        return $users;
    }
    
    // Get all businesses
    public function getAllBusinesses() {
        $result = $this->conn->query("SELECT * FROM businesses ORDER BY created_at DESC");
        $businesses = [];
        
        while ($row = $result->fetch_assoc()) {
            $businesses[] = $row;
        }
        
        return $businesses;
    }
    
    // Get platform stats
    public function getPlatformStats() {
        $stats = [];
        
        // Total users
        $result = $this->conn->query("SELECT COUNT(*) as count FROM users");
        $stats['total_users'] = $result->fetch_assoc()['count'];
        
        // Total businesses
        $result = $this->conn->query("SELECT COUNT(*) as count FROM businesses WHERE is_approved = 1");
        $stats['total_businesses'] = $result->fetch_assoc()['count'];
        
        // Total deals
        $result = $this->conn->query("SELECT COUNT(*) as count FROM deals WHERE status = 'active'");
        $stats['total_deals'] = $result->fetch_assoc()['count'];
        
        // Total clicks
        $result = $this->conn->query("SELECT SUM(clicks) as total FROM deals");
        $stats['total_clicks'] = $result->fetch_assoc()['total'] ?? 0;
        
        // Pending approvals
        $result = $this->conn->query("SELECT COUNT(*) as count FROM businesses WHERE is_approved = 0");
        $stats['pending_businesses'] = $result->fetch_assoc()['count'];
        
        $result = $this->conn->query("SELECT COUNT(*) as count FROM deals WHERE status = 'pending'");
        $stats['pending_deals'] = $result->fetch_assoc()['count'];
        
        return $stats;
    }
}
?>