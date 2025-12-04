<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Testimonial.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate testimonial object
$testimonial = new Testimonial($db);

// Check if rating filter is set
$rating = isset($_GET['rating']) ? $_GET['rating'] : null;

// Get testimonials
if($rating) {
    $result = $testimonial->readByRating($rating);
} else {
    $result = $testimonial->read();
}

// Check if any testimonials exist
if($result->num_rows > 0) {
    // Testimonials array
    $testimonials_arr = array();
    $testimonials_arr['success'] = true;
    $testimonials_arr['data'] = array();
    
    // Get average rating and count
    $testimonials_arr['stats'] = array(
        'average_rating' => round($testimonial->getAverageRating(), 1),
        'total_count' => $testimonial->getCount()
    );
    
    // Fetch data
    while($row = $result->fetch_assoc()) {
        extract($row);
        
        $testimonial_item = array(
            'id' => $id,
            'name' => $name,
            'text' => $text,
            'rating' => intval($rating),
            'created_at' => $created_at,
            'updated_at' => $updated_at
        );
        
        array_push($testimonials_arr['data'], $testimonial_item);
    }
    
    // Convert to JSON
    http_response_code(200);
    echo json_encode($testimonials_arr);
    
} else {
    // No testimonials found
    http_response_code(200);
    echo json_encode(array(
        'success' => true,
        'data' => array(),
        'stats' => array(
            'average_rating' => 0,
            'total_count' => 0
        ),
        'message' => 'No testimonials found.'
    ));
}

$database->closeConnection();
?>