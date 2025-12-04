<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Product.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate product object
$product = new Product($db);

// Check if category filter is set
$category = isset($_GET['category']) ? $_GET['category'] : null;

// Get products
if($category) {
    $result = $product->readByCategory($category);
} else {
    $result = $product->read();
}

// Check if any products exist
if($result->num_rows > 0) {
    // Products array
    $products_arr = array();
    $products_arr['success'] = true;
    $products_arr['data'] = array();
    
    // Fetch data
    while($row = $result->fetch_assoc()) {
        extract($row);
        
        $product_item = array(
            'id' => $id,
            'name' => $name,
            'category' => $category,
            'price' => floatval($price),
            'image' => $image,
            'description' => $description,
            'created_at' => $created_at,
            'updated_at' => $updated_at
        );
        
        array_push($products_arr['data'], $product_item);
    }
    
    // Convert to JSON
    http_response_code(200);
    echo json_encode($products_arr);
    
} else {
    // No products found
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'data' => array(),
        'message' => 'No products found.'
    ));
}

$database->closeConnection();
?>