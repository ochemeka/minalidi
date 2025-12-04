<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: DELETE');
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

// Validate ID
if(!empty($data->id)) {
    // Set ID to delete
    $product->id = $data->id;
    
    // Delete product
    if($product->delete()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Product deleted successfully.'
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to delete product.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to delete product. No ID provided.'
    ));
}

$database->closeConnection();
?>