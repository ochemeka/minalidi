<?php
// Headers
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With');

// Include database and model files
include_once '../../config/database.php';
include_once '../../models/Admin.php';

// Instantiate DB & connect
$database = new Database();
$db = $database->getConnection();

// Instantiate admin object
$admin = new Admin($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Validate required fields
if(!empty($data->username) && !empty($data->password)) {
    
    // Set admin credentials
    $admin->username = $data->username;
    $admin->password = $data->password;
    
    // Attempt login
    if($admin->login()) {
        // Generate token for session
        $token = $admin->generateToken();
        
        http_response_code(200);
        echo json_encode(array(
            'success' => true,
            'message' => 'Login successful.',
            'data' => array(
                'id' => $admin->id,
                'username' => $admin->username,
                'token' => $token,
                'created_at' => $admin->created_at
            )
        ));
    } else {
        http_response_code(401);
        echo json_encode(array(
            'success' => false,
            'message' => 'Invalid username or password.'
        ));
    }
} else {
    http_response_code(400);
    echo json_encode(array(
        'success' => false,
        'message' => 'Username and password are required.'
    ));
}

$database->closeConnection();
?>