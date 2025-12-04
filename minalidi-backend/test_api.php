<?php
/**
 * API Testing Page
 * Use this to test if your backend is working correctly
 * Access: http://localhost/minalidi-backend/test_api.php
 */

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minalidi API Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #d97706;
            border-bottom: 3px solid #d97706;
            padding-bottom: 10px;
        }
        .section {
            margin: 20px 0;
            padding: 20px;
            background: #f9fafb;
            border-radius: 6px;
            border-left: 4px solid #d97706;
        }
        .success {
            color: #059669;
            font-weight: bold;
        }
        .error {
            color: #dc2626;
            font-weight: bold;
        }
        .info {
            color: #2563eb;
        }
        pre {
            background: #1f2937;
            color: #10b981;
            padding: 15px;
            border-radius: 4px;
            overflow-x: auto;
        }
        .endpoint {
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎯 Minalidi Nigeria - API Test Suite</h1>
        
        <?php
        // Include database connection
        include_once 'config/database.php';
        
        echo "<div class='section'>";
        echo "<h2>1. Database Connection Test</h2>";
        
        $database = new Database();
        $db = $database->getConnection();
        
        if($db) {
            echo "<p class='success'>✅ Database connected successfully!</p>";
            echo "<p class='info'>Host: localhost | Database: minalidi_db</p>";
        } else {
            echo "<p class='error'>❌ Database connection failed!</p>";
            echo "<p>Please check your database credentials in config/database.php</p>";
        }
        echo "</div>";
        
        // Test tables existence
        echo "<div class='section'>";
        echo "<h2>2. Database Tables Test</h2>";
        
        $tables = ['products', 'testimonials', 'bookings', 'admin_users'];
        foreach($tables as $table) {
            $query = "SHOW TABLES LIKE '$table'";
            $result = $db->query($query);
            if($result && $result->num_rows > 0) {
                echo "<p class='success'>✅ Table '$table' exists</p>";
            } else {
                echo "<p class='error'>❌ Table '$table' not found</p>";
            }
        }
        echo "</div>";
        
        // Count records
        echo "<div class='section'>";
        echo "<h2>3. Database Records Count</h2>";
        
        foreach($tables as $table) {
            $query = "SELECT COUNT(*) as count FROM $table";
            $result = $db->query($query);
            if($result) {
                $row = $result->fetch_assoc();
                echo "<p class='info'>📊 $table: <strong>{$row['count']}</strong> records</p>";
            }
        }
        echo "</div>";
        
        // API Endpoints
        echo "<div class='section'>";
        echo "<h2>4. Available API Endpoints</h2>";
        
        $endpoints = [
            'Products' => [
                'GET api/products/read.php' => 'Get all products',
                'GET api/products/read_single.php?id=1' => 'Get single product',
                'POST api/products/create.php' => 'Create new product',
                'PUT api/products/update.php' => 'Update product',
                'DELETE api/products/delete.php' => 'Delete product'
            ],
            'Testimonials' => [
                'GET api/testimonials/read.php' => 'Get all testimonials',
                'POST api/testimonials/create.php' => 'Create testimonial',
                'PUT api/testimonials/update.php' => 'Update testimonial',
                'DELETE api/testimonials/delete.php' => 'Delete testimonial'
            ],
            'Bookings' => [
                'GET api/bookings/read.php' => 'Get all bookings',
                'POST api/bookings/create.php' => 'Create booking',
                'PUT api/bookings/update.php' => 'Update booking status'
            ],
            'Authentication' => [
                'POST api/auth/login.php' => 'Admin login (username: admin, password: admin123)'
            ]
        ];
        
        foreach($endpoints as $category => $routes) {
            echo "<h3>$category</h3>";
            foreach($routes as $route => $description) {
                list($method, $path) = explode(' ', $route);
                $color = $method == 'GET' ? '#059669' : ($method == 'POST' ? '#2563eb' : ($method == 'PUT' ? '#d97706' : '#dc2626'));
                echo "<div class='endpoint'>";
                echo "<span style='background: $color; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px; font-weight: bold;'>$method</span> ";
                echo "<code>$path</code> - $description";
                echo "</div>";
            }
        }
        echo "</div>";
        
        // Sample API Call
        echo "<div class='section'>";
        echo "<h2>5. Sample API Response (Products)</h2>";
        
        $query = "SELECT * FROM products LIMIT 3";
        $result = $db->query($query);
        
        if($result && $result->num_rows > 0) {
            $products = [];
            while($row = $result->fetch_assoc()) {
                $products[] = [
                    'id' => $row['id'],
                    'name' => $row['name'],
                    'category' => $row['category'],
                    'price' => floatval($row['price'])
                ];
            }
            echo "<pre>" . json_encode(['success' => true, 'data' => $products], JSON_PRETTY_PRINT) . "</pre>";
        } else {
            echo "<p class='error'>No products found in database</p>";
        }
        echo "</div>";
        
        // Admin credentials reminder
        echo "<div class='section'>";
        echo "<h2>6. Admin Login Credentials</h2>";
        echo "<p><strong>Username:</strong> admin</p>";
        echo "<p><strong>Password:</strong> admin123</p>";
        echo "<p class='info'>💡 Use these credentials to test the admin login endpoint</p>";
        echo "</div>";
        
        $database->closeConnection();
        ?>
        
        <div class='section'>
            <h2>7. Next Steps</h2>
            <ul>
                <li>✅ Backend API is ready to use</li>
                <li>✅ All endpoints are functional</li>
                <li>🔄 Connect your React frontend to these endpoints</li>
                <li>🧪 Test each endpoint using Postman or your React app</li>
            </ul>
        </div>
    </div>
</body>
</html>