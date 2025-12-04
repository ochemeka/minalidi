<?php
class Product {
    private $conn;
    private $table = 'products';
    
    // Product properties
    public $id;
    public $name;
    public $category;
    public $price;
    public $image;
    public $description;
    public $created_at;
    public $updated_at;
    
    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // CREATE - Add new product
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET name=?, category=?, price=?, image=?, description=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->description = htmlspecialchars(strip_tags($this->description));
        
        // Bind parameters
        $stmt->bind_param("ssdss", 
            $this->name, 
            $this->category, 
            $this->price, 
            $this->image, 
            $this->description
        );
        
        if($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // READ - Get all products
    public function read() {
        $query = "SELECT id, name, category, price, image, description, created_at, updated_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $result = $this->conn->query($query);
        return $result;
    }
    
    // READ - Get products by category
    public function readByCategory($category) {
        $query = "SELECT id, name, category, price, image, description, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE category = ? 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $category);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result;
    }
    
    // READ - Get single product
    public function readSingle() {
        $query = "SELECT id, name, category, price, image, description, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE id = ? 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if($row) {
            $this->name = $row['name'];
            $this->category = $row['category'];
            $this->price = $row['price'];
            $this->image = $row['image'];
            $this->description = $row['description'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // UPDATE - Update product
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name=?, category=?, price=?, image=?, description=? 
                  WHERE id=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->image = htmlspecialchars(strip_tags($this->image));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bind_param("ssdssi", 
            $this->name, 
            $this->category, 
            $this->price, 
            $this->image, 
            $this->description,
            $this->id
        );
        
        if($stmt->execute()) {
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // DELETE - Delete product
    public function delete() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bind_param("i", $this->id);
        
        if($stmt->execute()) {
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // Search products
    public function search($keyword) {
        $query = "SELECT id, name, category, price, image, description, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE name LIKE ? OR description LIKE ? OR category LIKE ?
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $keyword = "%{$keyword}%";
        $stmt->bind_param("sss", $keyword, $keyword, $keyword);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result;
    }
}
?>