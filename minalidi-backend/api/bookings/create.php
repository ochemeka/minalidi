<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Booking.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate booking object
$booking = new Booking($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if(
    !empty($data->name) &&
    !empty($data->email) &&
    !empty($data->phone)
) {
    // Validate email format
    if(!filter_var($data->email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid email format.'
        ));
        exit;
    }
    
    // Set booking property values
    $booking->name = $data->name;
    $booking->email = $data->email;
    $booking->phone = $data->phone;
    $booking->message = isset($data->message) ? $data->message : '';
    $booking->status = 'pending';
    
    // Create booking
    if($booking->create()) {
        http_response_code(201);
        echo json_encode(array(
            'success' => true,
            'message' => 'Booking created successfully. We will contact you soon!',
            'id' => $booking->id
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to create booking. Please try again.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to create booking. Required fields: name, email, phone.'
    ));
}

$database->closeConnection();
?>