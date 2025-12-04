<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Booking.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate booking object
$booking = new Booking($db);

// Check if status filter is set
$status = isset($_GET['status']) ? $_GET['status'] : null;

// Get bookings
if($status) {
    $result = $booking->readByStatus($status);
} else {
    $result = $booking->read();
}

// Check if any bookings exist
if($result->num_rows > 0) {
    // Bookings array
    $bookings_arr = array();
    $bookings_arr['success'] = true;
    $bookings_arr['data'] = array();
    
    // Get statistics
    $bookings_arr['stats'] = array(
        'total' => $booking->getTotalCount(),
        'pending' => $booking->getCountByStatus('pending'),
        'confirmed' => $booking->getCountByStatus('confirmed'),
        'completed' => $booking->getCountByStatus('completed'),
        'cancelled' => $booking->getCountByStatus('cancelled')
    );
    
    // Fetch data
    while($row = $result->fetch_assoc()) {
        extract($row);
        
        $booking_item = array(
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'status' => $status,
            'created_at' => $created_at
        );
        
        array_push($bookings_arr['data'], $booking_item);
    }
    
    // Convert to JSON
    http_response_code(200);
    echo json_encode($bookings_arr);
    
} else {
    // No bookings found
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'data' => array(),
        'stats' => array(
            'total' => 0,
            'pending' => 0,
            'confirmed' => 0,
            'completed' => 0,
            'cancelled' => 0
        ),
        'message' => 'No bookings found.'
    ));
}

$database->closeConnection();
?>