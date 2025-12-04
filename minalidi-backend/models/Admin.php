<?php
class Admin {
    private $conn;
    private $table = 'admin_users';
    
    // Admin properties
    public $id;
    public $username;
    public $password;
    public $created_at;
    
    // Constructor with DB connection
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // Login - Authenticate admin
    public function login() {
        $query = "SELECT id, username, password, created_at 
                  FROM " . $this->table . " 
                  WHERE username = ? 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->username = htmlspecialchars(strip_tags($this->username));
        
        // Bind parameter
        $stmt->bind_param("s", $this->username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if($row) {
            // Verify password
            if(password_verify($this->password, $row['password'])) {
                $this->id = $row['id'];
                $this->created_at = $row['created_at'];
                
                $stmt->close();
                return true;
            }
        }
        
        $stmt->close();
        return false;
    }
    
    // CREATE - Add new admin
    public function create() {
        $query = "INSERT INTO " . $this->table . " 
                  SET username=?, password=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Clean data
        $this->username = htmlspecialchars(strip_tags($this->username));
        
        // Hash password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        
        // Bind parameters
        $stmt->bind_param("ss", $this->username, $hashed_password);
        
        if($stmt->execute()) {
            $this->id = $this->conn->insert_id;
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // READ - Get all admins
    public function read() {
        $query = "SELECT id, username, created_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC";
        
        $result = $this->conn->query($query);
        return $result;
    }
    
    // UPDATE - Change password
    public function updatePassword() {
        $query = "UPDATE " . $this->table . " 
                  SET password=? 
                  WHERE id=?";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash new password
        $hashed_password = password_hash($this->password, PASSWORD_DEFAULT);
        $this->id = htmlspecialchars(strip_tags($this->id));
        
        // Bind parameters
        $stmt->bind_param("si", $hashed_password, $this->id);
        
        if($stmt->execute()) {
            $stmt->close();
            return true;
        }
        
        $stmt->close();
        return false;
    }
    
    // DELETE - Delete admin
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
    
    // Check if username exists
    public function usernameExists() {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE username = ? 
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $this->username = htmlspecialchars(strip_tags($this->username));
        $stmt->bind_param("s", $this->username);
        $stmt->execute();
        
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        
        return $exists;
    }
    
    // Generate JWT token (for session management)
    public function generateToken() {
        // Simple token generation (you can use JWT library for production)
        return bin2hex(random_bytes(32));
    }
}
?>