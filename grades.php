<?php
include_once 'php/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades - Virtual Classroom</title>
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
                <h1><i class="fas fa-chart-bar"></i> My Grades</h1>
                
                <div class="grade-summary" style="display: flex; gap: 20px; margin: 30px 0;">
                    <div class="summary-card auth-card" style="flex: 1; padding: 25px; text-align: center; background: white;">
                        <h3>Overall Average</h3>
                        <div class="grade-circle" id="overall-grade" style="width: 100px; height: 100px; border-radius: 50%; border: 5px solid var(--primary); display: flex; align-items: center; justify-content: center; margin: 15px auto; font-size: 24px; font-weight: 700; color: var(--primary);">
                            <span>--</span>
                        </div>
                    </div>
                    <div class="summary-card auth-card" style="flex: 2; padding: 25px; background: white;">
                        <h3>Completed Assignments</h3>
                        <div class="progress-box" style="margin-top: 25px;">
                            <div class="progress-container" style="height: 12px; background: #eee; border-radius: 6px; overflow: hidden; margin-bottom: 10px;">
                                <div class="progress-bar" id="completed-bar" style="height: 100%; background: var(--primary); width: 0%;"></div>
                            </div>
                            <span id="completed-text" style="font-weight: 600; color: var(--text-light);">0/0 Assignments Completed</span>
                        </div>
                    </div>
                </div>
                
                <div class="grades-table-container auth-card" style="background: white; padding: 20px; border-radius: 16px;">
                    <table class="grades-table" id="grades-table" style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="border-bottom: 2px solid #eee;">
                                <th style="padding: 15px; text-align: left;">Course</th>
                                <th style="padding: 15px; text-align: left;">Assignment</th>
                                <th style="padding: 15px; text-align: left;">Due Date</th>
                                <th style="padding: 15px; text-align: left;">Status</th>
                                <th style="padding: 15px; text-align: left;">Grade</th>
                                <th style="padding: 15px; text-align: left;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Grades will be loaded here via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/grades.js"></script>
</body>
</html>
