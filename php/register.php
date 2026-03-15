<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once 'config.php';
header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Registration failed'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    
    // Validate input
    if (empty($name) || empty($email) || empty($password)) {
        $response = ['success' => false, 'message' => 'All fields are required'];
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $response = ['success' => false, 'message' => 'Email already registered'];
        } else {
            // Hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);
            
            if ($stmt->execute()) {
                $response = ['success' => true];
            }
        }
    }
}

// Clear buffer and send JSON
ob_end_clean();
echo json_encode($response);
exit;
?>