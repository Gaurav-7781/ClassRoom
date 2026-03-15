<?php
include_once 'php/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Classroom Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Top Navigation Bar -->
        <header class="top-nav">
            <div class="logo-container">
                <div class="logo">Virtual Classroom</div>
                <div class="mobile-menu-btn"><i class="fas fa-bars"></i></div>
            </div>
            <div class="search-bar">
                <input type="text" placeholder="Search courses, materials..." id="search-input">
                <button id="search-btn"><i class="fas fa-search"></i></button>
            </div>
            <div class="notification-area">
                <div class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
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
            </div>
        </header>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Sidebar Navigation -->
            <?php include_once 'php/sidebar.php'; ?>

            <!-- Dashboard Content -->
            <div class="content-area">
                <!-- Welcome Banner with Date/Time -->
                <section class="welcome-banner">
                    <div class="welcome-text">  
                        <h1>Welcome back, <span id="greeting-name"><?php echo explode(' ', $_SESSION['name'])[0]; ?></span>!</h1>
                        <p id="datetime">Loading date and time...</p>
                    </div>
                    <div class="welcome-stats">
                        <div class="stat-card">
                            <i class="fas fa-book-open"></i>
                            <div>
                                <span class="stat-number" id="active-courses">0</span>
                                <span class="stat-label">Active Courses</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-tasks"></i>
                            <div>
                                <span class="stat-number" id="pending-assignments">0</span>
                                <span class="stat-label">Pending Assignments</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <i class="fas fa-calendar-check"></i>
                            <div>
                                <span class="stat-number" id="upcoming-classes">0</span>
                                <span class="stat-label">Classes Today</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Upcoming Classes Section -->
                <section class="upcoming-section">
                    <div class="section-header">
                        <h2><i class="fas fa-calendar-day"></i> Today's Schedule</h2>
                        <a href="calendar.php" class="view-all">View All</a>
                    </div>
                    <div class="schedule-container" id="today-schedule">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                </section>

                <!-- Courses Overview Section -->
                <section class="courses-section">
                    <div class="section-header">
                        <h2><i class="fas fa-book"></i> My Courses</h2>
                        <a href="courses.php" class="view-all">View All</a>
                    </div>
                    <div class="courses-grid" id="courses-grid">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                </section>

                <!-- Recent Announcements Section -->
                <section class="announcements-section">
                    <div class="section-header">
                        <h2><i class="fas fa-bullhorn"></i> Recent Announcements</h2>
                        <a href="announcements.php" class="view-all">View All</a>
                    </div>
                    <div class="announcements-list" id="announcements-list">
                        <!-- Dynamic content will be loaded here -->
                    </div>
                </section>
            </div>
        </div>

        <!-- Profile Dropdown Menu (hidden by default) -->
        <div class="profile-dropdown" id="profile-dropdown">
            <div class="dropdown-header">
                <div class="profile-pic" style="background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; width: 50px; height: 50px; font-size: 1.5rem;">
                     <i class="fas fa-user"></i>
                </div>
                <div>
                    <h4 id="dropdown-username"><?php echo $_SESSION['name']; ?></h4>
                    <p id="dropdown-role"><?php echo ucfirst($_SESSION['role']); ?></p>
                </div>
            </div>
            <ul>
                <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="php/logout.php" id="logout-link-dropdown"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- We keep the script because dashboard.js still needs to load some dynamic parts via AJAX -->
    <script src="js/dashboard.js"></script>
    <script src="js/script.js"></script>
</body>
</html>
