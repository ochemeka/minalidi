<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: PUT');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Product.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate product object
$product = new Product($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if(
    !empty($data->id) &&
    !empty($data->name) &&
    !empty($data->category) &&
    !empty($data->price) &&
    !empty($data->image)
) {
    // Set ID to update
    $product->id = $data->id;
    
    // Set product property values
    $product->name = $data->name;
    $product->category = $data->category;
    $product->price = $data->price;
    $product->image = $data->image;
    $product->description = isset($data->description) ? $data->description : '';
    
    // Update product
    if($product->update()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Product updated successfully.'
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to update product.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to update product. Data is incomplete.'
    ));
}

$database->closeConnection();
?>