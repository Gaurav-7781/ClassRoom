<?php
include_once 'php/auth.php';
requireLogin();

$course_id = isset($_GET['course']) ? intval($_GET['course']) : 1;

// Fetch course details
$stmt = $conn->prepare("SELECT c.title, u.name as teacher_name 
                       FROM courses c 
                       JOIN users u ON c.teacher_id = u.id 
                       WHERE c.id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course_result = $stmt->get_result();
$course = $course_result->fetch_assoc();

if (!$course) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $course['title']; ?> - Virtual Classroom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>const CURRENT_COURSE_ID = <?php echo $course_id; ?>;</script>
</head>
<body>
    <div class="dashboard-container">
        <!-- Top Navigation Bar -->
        <header class="top-nav">
            <div class="logo-container">
                <a href="dashboard.php" class="logo">Virtual Classroom</a>
                <div class="mobile-menu-btn"><i class="fas fa-bars"></i></div>
            </div>
            <div class="class-info">
                <h3><?php echo $course['title']; ?></h3>
                <p>With <?php echo $course['teacher_name']; ?></p>
            </div>
            <div class="notification-area">
                <div class="profile-section">
                    <div class="profile-info">
                        <span id="username"><?php echo $_SESSION['name']; ?></span>
                    </div>
                    <div class="profile-pic" style="background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 35px; height: 35px;">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Classroom Content -->
        <div class="classroom-content">
            <!-- Video Feed Section -->
            <div class="video-section">
                <div class="main-video">
                    <div class="video-placeholder">
                        <i class="fas fa-user-tie"></i>
                        <p>Professor's Camera</p>
                    </div>
                </div>
                <div class="video-controls">
                    <button class="control-btn mic-control">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <button class="control-btn video-control">
                        <i class="fas fa-video"></i>
                    </button>
                    <button class="control-btn screen-share">
                        <i class="fas fa-desktop"></i>
                    </button>
                    <button class="control-btn leave-class">
                        <i class="fas fa-sign-out-alt"></i> Leave
                    </button>
                </div>
            </div>

            <!-- Classroom Sidebar -->
            <div class="classroom-sidebar">
                <div class="sidebar-tabs">
                    <button class="tab-btn active" data-tab="chat"><i class="fas fa-comments"></i> Chat</button>
                    <button class="tab-btn" data-tab="participants"><i class="fas fa-users"></i> Participants</button>
                    <button class="tab-btn" data-tab="whiteboard"><i class="fas fa-chalkboard"></i> Whiteboard</button>
                </div>

                <div class="tab-content active" id="chat-tab">
                    <div class="chat-messages" id="chat-messages">
                        <!-- Messages will appear here -->
                    </div>
                    <div class="chat-input">
                        <input type="text" placeholder="Type your message..." id="message-input">
                        <button id="send-message"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </div>

                <div class="tab-content" id="participants-tab">
                    <div class="participants-list">
                        <!-- Participants will appear here -->
                    </div>
                </div>

                <div class="tab-content" id="whiteboard-tab">
                    <canvas id="whiteboard" width="400" height="500"></canvas>
                    <div class="whiteboard-tools">
                        <input type="color" id="draw-color" value="#000000">
                        <input type="range" id="draw-width" min="1" max="20" value="3">
                        <button id="clear-whiteboard"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/classroom.js"></script>
</body>
</html>
