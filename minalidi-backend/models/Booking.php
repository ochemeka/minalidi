<?php
class Booking {
    private $conn;
    private $table = 'bookings';
    
    // Booking properties
    public $id;
    public $name;
    public $email;
    public $phone;
    public $message;
    public $status;
    public $created_at;
    
    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // CREATE - Add new booking
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET name=?, email=?, phone=?, message=?, status=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->message = htmlspecialchars(strip_tags($this->message));
        $this->status = isset($this->status) ? $this->status : 'pending';
        
        // Bind parameters
        $stmt->bind_param("sssss", 
            $this->name, 
            $this->email, 
            $this->phone, 
            $this->message,
            $this->status
        );
        
        if($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // READ - Get all bookings
    public function read() {
        $query = "SELECT id, name, email, phone, message, status, created_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $result = $this->conn->query($query);
        return $result;
    }
    
    // READ - Get bookings by status
    public function readByStatus($status) {
        $query = "SELECT id, name, email, phone, message, status, created_at 
                  FROM " . $this->table . " 
                  WHERE status = ? 
                  ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $stmt->close();
        
        return $result;
    }
    
    // READ - Get single booking
    public function readSingle() {
        $query = "SELECT id, name, email, phone, message, status, created_at 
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
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->message = $row['message'];
            $this->status = $row['status'];
            $this->created_at = $row['created_at'];
            
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // UPDATE - Update booking status
    public function updateStatus() {
        $query = "UPDATE " . $this->table . " 
                  SET status=? 
                  WHERE id=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bind_param("si", $this->status, $this->id);
        
        if($stmt->execute()) {
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // DELETE - Delete booking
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
    
    // Get bookings count by status
    public function getCountByStatus($status) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        
        return $row['total'] ?? 0;
    }
    
    // Get total bookings count
    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        
        $result = $this->conn->query($query);
        $row = $result->fetch_assoc();
        
        return $row['total'] ?? 0;
    }
    
    // Check if email exists
    public function emailExists() {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE email = ? 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $this->email);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }
}
?>