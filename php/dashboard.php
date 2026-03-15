<?php
error_reporting(0);
ini_set('display_errors', 0);
ob_start();

require_once 'auth.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    $response = ['success' => false, 'message' => 'Unauthorized'];
    ob_end_clean();
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch stats
$stats = [
    'courses' => 0,
    'assignments' => 0,
    'classes' => 0
];

if ($role === 'student') {
    // Count enrolled courses
    $result = $conn->query("SELECT COUNT(*) as count FROM enrollments WHERE student_id = $user_id");
    if ($result) $stats['courses'] = $result->fetch_assoc()['count'];

    // Count pending assignments
    $result = $conn->query("SELECT COUNT(*) as count FROM assignments a 
                            JOIN enrollments e ON a.course_id = e.course_id
                            WHERE e.student_id = $user_id 
                            AND a.id NOT IN (SELECT assignment_id FROM submissions WHERE student_id = $user_id)");
    if ($result) $stats['assignments'] = $result->fetch_assoc()['count'];
} else {
    // Count courses taught
    $result = $conn->query("SELECT COUNT(*) as count FROM courses WHERE teacher_id = $user_id");
    if ($result) $stats['courses'] = $result->fetch_assoc()['count'];
}

// Fetch schedule
$schedule = [];
$result = $conn->query("SELECT a.title, u.name as instructor, 'Online' as location, DATE_FORMAT(a.due_date, '%h:%i %p') as time 
                        FROM assignments a 
                        JOIN courses c ON a.course_id = c.id 
                        JOIN users u ON c.teacher_id = u.id 
                        JOIN enrollments e ON c.id = e.course_id 
                        WHERE e.student_id = $user_id 
                        AND DATE(a.due_date) = CURDATE()
                        ORDER BY a.due_date ASC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $schedule[] = [
            'time' => $row['time'],
            'course' => $row['title'],
            'instructor' => $row['instructor'],
            'location' => $row['location']
        ];
    }
}

// Fetch announcements
$announcements = [];
$result = $conn->query("SELECT a.*, c.title as course_title FROM announcements a 
                        JOIN courses c ON a.course_id = c.id 
                        ORDER BY a.created_at DESC LIMIT 5");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $announcements[] = [
            'title' => $row['title'],
            'content' => $row['content'],
            'course' => $row['course_title'],
            'date' => date('M d, Y', strtotime($row['created_at']))
        ];
    }
}

$response = [
    'success' => true,
    'stats' => $stats,
    'schedule' => $schedule,
    'announcements' => $announcements
];

// Clear buffer and send JSON
ob_end_clean();
echo json_encode($response);
exit;
?>
