<?php
class Testimonial {
    private $conn;
    private $table = 'testimonials';
    
    // Testimonial properties
    public $id;
    public $name;
    public $text;
    public $rating;
    public $created_at;
    public $updated_at;
    
    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // CREATE - Add new testimonial
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET name=?, text=?, rating=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->text = htmlspecialchars(strip_tags($this->text));
        $this->rating = htmlspecialchars(strip_tags($this->rating));
        
        // Bind parameters
        $stmt->bind_param("ssi", 
            $this->name, 
            $this->text, 
            $this->rating
        );
        
        if($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // READ - Get all testimonials
    public function read() {
        $query = "SELECT id, name, text, rating, created_at, updated_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $result = $this->conn->query($query);
        return $result;
    }
    
    // READ - Get testimonials by rating
    public function readByRating($rating) {
        $query = "SELECT id, name, text, rating, created_at, updated_at 
                  FROM " . $this->table . " 
                  WHERE rating = ? 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $rating);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result;
    }
    
    // READ - Get single testimonial
    public function readSingle() {
        $query = "SELECT id, name, text, rating, created_at, updated_at 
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
            $this->text = $row['text'];
            $this->rating = $row['rating'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // UPDATE - Update testimonial
    public function update() {
        $query = "UPDATE " . $this->table . " 
                  SET name=?, text=?, rating=? 
                  WHERE id=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->text = htmlspecialchars(strip_tags($this->text));
        $this->rating = htmlspecialchars(strip_tags($this->rating));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bind_param("ssii", 
            $this->name, 
            $this->text, 
            $this->rating,
            $this->id
        );
        
        if($stmt->execute()) {
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // DELETE - Delete testimonial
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
    
    // Get average rating
    public function getAverageRating() {
        $query = "SELECT AVG(rating) as avg_rating FROM " . $this->table;
        
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        
        return $row['avg_rating'] ?? 0;
    }
    
    // Get testimonial count
    public function getCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        
        return $row['total'] ?? 0;
    }
}
?>