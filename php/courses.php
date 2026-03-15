<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once 'auth.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => 'Something went wrong'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $course_id = isset($_GET['id']) ? intval($_GET['id']) : null;
    $action = isset($_GET['action']) ? $_GET['action'] : 'list';

    if ($action === 'participants' && $course_id) {
        // Get participants (teacher + enrolled students)
        $participants = [];
        
        // Teacher
        $stmt = $conn->prepare("SELECT u.name, 'teacher' as role, u.id FROM users u 
                               JOIN courses c ON u.id = c.teacher_id 
                               WHERE c.id = ?");
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($row = $res->fetch_assoc()) {
            $row['is_you'] = ($row['id'] == $_SESSION['user_id']);
            $participants[] = $row;
        }
        
        // Students
        $stmt = $conn->prepare("SELECT u.name, 'student' as role, u.id FROM users u 
                               JOIN enrollments e ON u.id = e.student_id 
                               WHERE e.course_id = ?");
        $stmt->bind_param("i", $course_id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $row['is_you'] = ($row['id'] == $_SESSION['user_id']);
            $participants[] = $row;
        }
        
        $response = ['success' => true, 'participants' => $participants];
    } else {
        // Get courses for current user
        if ($_SESSION['role'] === 'teacher') {
            $stmt = $conn->prepare("SELECT * FROM courses WHERE teacher_id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
        } else {
            $stmt = $conn->prepare("SELECT c.* FROM courses c 
                                  JOIN enrollments e ON c.id = e.course_id 
                                  WHERE e.student_id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $courses = [];
        
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
        
        $response = ['success' => true, 'courses' => $courses];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new course (teacher/admin only)
    if ($_SESSION['role'] !== 'teacher' && $_SESSION['role'] !== 'admin') {
        $response = ['success' => false, 'message' => 'Unauthorized'];
    } else {
        $data = json_decode(file_get_contents('php://input'), true);
        $title = $data['title'] ?? '';
        $code = $data['code'] ?? '';
        $description = $data['description'] ?? '';
        $teacher_id = $_SESSION['user_id'];
        
        $stmt = $conn->prepare("INSERT INTO courses (title, code, description, teacher_id) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssi", $title, $code, $description, $teacher_id);
        
        if ($stmt->execute()) {
            $response = ['success' => true, 'course_id' => $stmt->insert_id];
        } else {
            $response = ['success' => false, 'message' => $conn->error];
        }
    }
}

// Clear buffer and send JSON
ob_end_clean();
echo json_encode($response);
exit;
?>