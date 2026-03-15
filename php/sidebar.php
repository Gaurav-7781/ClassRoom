<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">
    <nav>
        <ul>
            <li class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                <a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li class="<?php echo $current_page == 'classroom.php' ? 'active' : ''; ?>">
                <a href="classroom.php" class="<?php echo $current_page == 'classroom.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chalkboard-teacher"></i> Classroom
                </a>
            </li>
            <li class="<?php echo $current_page == 'courses.php' ? 'active' : ''; ?>">
                <a href="courses.php" class="<?php echo $current_page == 'courses.php' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i> My Courses
                </a>
            </li>
            <li class="<?php echo $current_page == 'assignments.php' ? 'active' : ''; ?>">
                <a href="assignments.php" class="<?php echo $current_page == 'assignments.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tasks"></i> Assignments
                </a>
            </li>
            <li class="<?php echo $current_page == 'grades.php' ? 'active' : ''; ?>">
                <a href="grades.php" class="<?php echo $current_page == 'grades.php' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i> Grades
                </a>
            </li>
            <li>
                <a href="#" id="logout-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>
</aside>
