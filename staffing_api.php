<?php
session_start();
header('Content-Type: application/json');

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aspironet_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit();
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit();
}

$action = $data['action'];

switch($action) {
    case 'submit_staffing_request':
        submitStaffingRequest($conn, $data);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}

$conn->close();

function submitStaffingRequest($conn, $data) {
    // Validate required fields
    $required = ['company_name', 'contact_person', 'email', 'phone', 'needs', 'positions', 'urgency'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            echo json_encode(['success' => false, 'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required']);
            return;
        }
    }
    
    // Sanitize inputs
    $company_name = $conn->real_escape_string($data['company_name']);
    $contact_person = $conn->real_escape_string($data['contact_person']);
    $email = $conn->real_escape_string($data['email']);
    $phone = $conn->real_escape_string($data['phone']);
    $needs = $conn->real_escape_string($data['needs']);
    $positions = intval($data['positions']);
    $urgency = $conn->real_escape_string($data['urgency']);
    $status = 'pending';
    $request_date = date('Y-m-d H:i:s');
    
    // Generate unique request ID
    $request_id = 'SR' . date('Ymd') . rand(1000, 9999);
    
    // Check if staffing_requests table exists, if not create it
    $table_check = $conn->query("SHOW TABLES LIKE 'staffing_requests'");
    if ($table_check->num_rows == 0) {
        $create_table = "CREATE TABLE IF NOT EXISTS staffing_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            request_id VARCHAR(50) NOT NULL UNIQUE,
            company_name VARCHAR(255) NOT NULL,
            contact_person VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(50) NOT NULL,
            needs TEXT NOT NULL,
            positions INT NOT NULL,
            urgency VARCHAR(50) NOT NULL,
            status VARCHAR(50) DEFAULT 'pending',
            request_date DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        $conn->query($create_table);
    }
    
    // Insert staffing request
    $sql = "INSERT INTO staffing_requests (request_id, company_name, contact_person, email, phone, needs, positions, urgency, status, request_date) 
            VALUES ('$request_id', '$company_name', '$contact_person', '$email', '$phone', '$needs', $positions, '$urgency', '$status', '$request_date')";
    
    if ($conn->query($sql) === TRUE) {
        // Send email notification (optional)
        $to = "Sales@aspironet.in";
        $subject = "New Staffing Request - $request_id";
        $message = "A new staffing request has been submitted.\n\n";
        $message .= "Request ID: $request_id\n";
        $message .= "Company: $company_name\n";
        $message .= "Contact Person: $contact_person\n";
        $message .= "Email: $email\n";
        $message .= "Phone: $phone\n";
        $message .= "Positions: $positions\n";
        $message .= "Urgency: $urgency\n";
        $message .= "Needs: $needs\n";
        $message .= "Request Date: $request_date\n";
        
        $headers = "From: noreply@aspironet.in\r\n";
        $headers .= "Reply-To: $email\r\n";
        
        // Uncomment to enable email notifications
        // mail($to, $subject, $message, $headers);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Staffing request submitted successfully! We will contact you shortly.',
            'request_id' => $request_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $conn->error]);
    }
}
?>