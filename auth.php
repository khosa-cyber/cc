<?php
require_once 'config.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function register($name, $email, $password, $user_type, $phone = '', $address = '') {
        $conn = $this->db->getConnection();
        
        // Check if user already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            return false; // User already exists
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type, phone, address) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$name, $email, $hashed_password, $user_type, $phone, $address]);
        
        return $result;
    }
    
    public function login($email, $password) {
        $conn = $this->db->getConnection();
        
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['user_email'] = $user['email'];
            return true;
        }
        
        return false;
    }
    
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
    }
    
    public function isFarmer() {
        return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'farmer';
    }
    
    public function logout() {
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
}
?>