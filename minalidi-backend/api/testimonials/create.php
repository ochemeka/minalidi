<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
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

// Validate required fields
if(
    !empty($data->name) &&
    !empty($data->text) &&
    !empty($data->rating)
) {
    // Validate rating (1-5)
    if($data->rating < 1 || $data->rating > 5) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Rating must be between 1 and 5.'
        ));
        exit;
    }
    
    // Set testimonial property values
    $testimonial->name = $data->name;
    $testimonial->text = $data->text;
    $testimonial->rating = $data->rating;
    
    // Create testimonial
    if($testimonial->create()) {
        http_response_code(201);
        echo json_encode(array(
            'success' => true,
            'message' => 'Testimonial created successfully.',
            'id' => $testimonial->id
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to create testimonial.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to create testimonial. Data is incomplete.'
    ));
}

$database->closeConnection();
?>