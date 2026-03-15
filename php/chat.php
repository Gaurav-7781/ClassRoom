<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once 'auth.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Something went wrong'];

if (!isLoggedIn()) {
    $response = ['success' => false, 'message' => 'Not authenticated'];
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = $_POST['message'] ?? '';
    $userId = $_SESSION['user_id'];
    $name = $_SESSION['name'];
    
    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO chat_messages (user_id, name, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $userId, $name, $message);
        
        if ($stmt->execute()) {
            $response = ['success' => true];
        } else {
            $response = ['success' => false, 'message' => 'Failed to send message'];
        }
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get chat messages
    $stmt = $conn->prepare("SELECT name, message, created_at FROM chat_messages ORDER BY created_at ASC");
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = [];
    
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    
    $response = ['success' => true, 'messages' => $messages];
}

// Clear buffer and send JSON
ob_end_clean();
echo json_encode($response);
exit;
?>