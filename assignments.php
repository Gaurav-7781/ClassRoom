<?php
include_once 'php/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments - Virtual Classroom</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="top-nav">
            <div class="logo-container">
                <a href="dashboard.php" class="logo">Virtual Classroom</a>
                <div class="mobile-menu-btn"><i class="fas fa-bars"></i></div>
            </div>
            <div class="profile-section">
                <div class="profile-info">
                    <span id="username"><?php echo $_SESSION['name']; ?></span>
                    <span id="user-role"><?php echo ucfirst($_SESSION['role']); ?></span>
                </div>
                <div class="profile-pic" style="background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 40px; height: 40px;">
                    <i class="fas fa-user"></i>
                </div>
            </div>
        </header>

        <div class="main-content">
            <?php include_once 'php/sidebar.php'; ?>

            <div class="content-area">
                <div class="assignments-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <h1><i class="fas fa-tasks"></i> Assignments</h1>
                    <div class="filter-options" style="display: flex; gap: 15px;">
                        <select id="course-filter" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                            <option value="all">All Courses</option>
                        </select>
                        <select id="status-filter" style="padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                            <option value="all">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="submitted">Submitted</option>
                            <option value="graded">Graded</option>
                        </select>
                    </div>
                </div>
                
                <div class="assignments-list" id="assignments-container">
                    <!-- Assignments will be loaded here via JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/assignments.js"></script>
</body>
</html>
