<?php
include_once 'php/auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Virtual Classroom</title>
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
                <h1><i class="fas fa-book"></i> My Courses</h1>
                
                <div class="courses-grid" id="courses-container">
                    <!-- Courses will be loaded here via JavaScript -->
                </div>
                
                <?php if ($_SESSION['role'] !== 'student'): ?>
                <!-- For Teachers/Admins -->
                <div class="add-course-box" id="add-course-box">
                    <button id="add-course-btn" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Course
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add Course Modal -->
    <div class="modal" id="course-modal">
        <div class="modal-content auth-card" style="max-width: 500px; margin: 100px auto; padding: 20px;">
            <div class="modal-header">
                <h2>Add New Course</h2>
                <span class="close-btn" style="cursor: pointer; float: right; font-size: 24px;">&times;</span>
            </div>
            <form id="course-form" class="auth-form" style="padding: 20px 0;">
                <div class="form-group">
                    <label for="course-title">Course Title</label>
                    <input type="text" id="course-title" required placeholder="e.g. Mathematics 101">
                </div>
                <div class="form-group">
                    <label for="course-code">Course Code</label>
                    <input type="text" id="course-code" required placeholder="e.g. MATH101">
                </div>
                <div class="form-group">
                    <label for="course-desc">Description</label>
                    <textarea id="course-desc" rows="4" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Create Course</button>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script src="js/courses.js"></script>
</body>
</html>
