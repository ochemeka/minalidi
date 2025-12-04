<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: PUT');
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
if(!empty($data->id) && !empty($data->status)) {
    // Validate status
    $valid_statuses = array('pending', 'confirmed', 'completed', 'cancelled');
    if(!in_array($data->status, $valid_statuses)) {
        http_response_code(400);
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid status. Valid statuses: pending, confirmed, completed, cancelled.'
        ));
        exit;
    }
    
    // Set ID and status to update
    $booking->id = $data->id;
    $booking->status = $data->status;
    
    // Update booking status
    if($booking->updateStatus()) {
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Booking status updated successfully.'
        ));
    } else {
        http_response_code(503);
        echo json_encode(array(
            'success' => false,
            'message' => 'Unable to update booking status.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Unable to update booking. Required fields: id, status.'
    ));
}

$database->closeConnection();
?>