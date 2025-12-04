<?php
// Database configuration
class Database {
    // Database credentials
    private $host = 'localhost';
    private $db_name = 'minalidi_db';
    private $username = 'root';
    private $password = '';
    
    public $conn;
    
    // Get database connection
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
            
            // Set charset to utf8mb4
            $this->conn->set_charset("utf8mb4");
            
            // Check connection
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
        } catch(Exception $e) {
            echo "Connection error: " . $e->getMessage();
        }
        
        return $this->conn;
    }
    
    // Close connection
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
        }
    }
}
?>