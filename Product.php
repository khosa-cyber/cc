<?php
require_once 'includes/config.php';

class Product {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    public function getAllProducts($category_id = null) {
        $conn = $this->db->getConnection();
        
        $sql = "SELECT p.*, u.name as farmer_name, c.name as category_name 
                FROM products p 
                JOIN users u ON p.farmer_id = u.id 
                JOIN categories c ON p.category_id = c.id 
                WHERE p.status = 'active'";
        
        $params = [];
        
        if ($category_id) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category_id;
        }
        
        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getProductById($id) {
        $conn = $this->db->getConnection();
        
        $stmt = $conn->prepare("SELECT p.*, u.name as farmer_name, c.name as category_name 
                               FROM products p 
                               JOIN users u ON p.farmer_id = u.id 
                               JOIN categories c ON p.category_id = c.id 
                               WHERE p.id = ?");
        $stmt->execute([$id]);
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function addProduct($farmer_id, $category_id, $name, $description, $price, $quantity, $image_url = '') {
        $conn = $this->db->getConnection();
        
        $stmt = $conn->prepare("INSERT INTO products (farmer_id, category_id, name, description, price, quantity, image_url) 
                               VALUES (?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$farmer_id, $category_id, $name, $description, $price, $quantity, $image_url]);
    }
    
    public function updateProduct($id, $category_id, $name, $description, $price, $quantity, $image_url = '') {
        $conn = $this->db->getConnection();
        
        if ($image_url) {
            $stmt = $conn->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, quantity = ?, image_url = ? WHERE id = ?");
            return $stmt->execute([$category_id, $name, $description, $price, $quantity, $image_url, $id]);
        } else {
            $stmt = $conn->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, quantity = ? WHERE id = ?");
            return $stmt->execute([$category_id, $name, $description, $price, $quantity, $id]);
        }
    }
    
    public function deleteProduct($id) {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("UPDATE products SET status = 'inactive' WHERE id = ?");
        return $stmt->execute([$id]);
    }
    
    public function getCategories() {
        $conn = $this->db->getConnection();
        $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>