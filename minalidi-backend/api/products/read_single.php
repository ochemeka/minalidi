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

// Get ID from URL parameter
$product->id = isset($_GET['id']) ? $_GET['id'] : die();

// Get product
if($product->readSingle()) {
    // Create array
    $product_arr = array(
        'success' => true,
        'data' => array(
            'id' => $product->id,
            'name' => $product->name,
            'category' => $product->category,
            'price' => floatval($product->price),
            'image' => $product->image,
            'description' => $product->description,
            'created_at' => $product->created_at,
            'updated_at' => $product->updated_at
        )
    );
    
    // Convert to JSON
    http_response_code(200);
    echo json_encode($product_arr);
    
} else {
    // Product not found
    http_response_code(404);
    echo json_encode(array(
        'success' => false,
        'message' => 'Product not found.'
    ));
}

$database->closeConnection();
?>