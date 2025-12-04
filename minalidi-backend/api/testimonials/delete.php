<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: DELETE');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Testimonial.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate testimonial object
$testimonial = new Testimonial($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate ID
if(!empty($data->id)) {
    // Set ID to delete
    $testimonial->id = $data->id;
    
    // Delete testimonial
    if($testimonial->delete()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Testimonial deleted successfully.'
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to delete testimonial.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to delete testimonial. No ID provided.'
    ));
}

$database->closeConnection();
?>