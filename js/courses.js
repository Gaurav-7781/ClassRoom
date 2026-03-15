document.addEventListener('DOMContentLoaded', function() {
    const coursesContainer = document.getElementById('courses-container');
    const addCourseBtn = document.getElementById('add-course-btn');
    const courseModal = document.getElementById('course-modal');
    const closeBtn = document.querySelector('.close-btn');
    const courseForm = document.getElementById('course-form');
    
    // Load courses
    fetchCourses();
    
    // Modal controls
    if (addCourseBtn) {
        addCourseBtn.addEventListener('click', () => courseModal.style.display = 'block');
    }
    if (closeBtn) {
        closeBtn.addEventListener('click', () => courseModal.style.display = 'none');
    }
    window.addEventListener('click', (e) => {
        if (e.target === courseModal) courseModal.style.display = 'none';
    });
    
    // Handle form submission
    if (courseForm) {
        courseForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';

            const courseData = {
                title: document.getElementById('course-title').value,
                code: document.getElementById('course-code').value,
                description: document.getElementById('course-desc').value
            };
            
            fetch('php/courses.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(courseData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    courseModal.style.display = 'none';
                    courseForm.reset();
                    fetchCourses();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = 'Create Course';
            });
        });
    }
    
    function fetchCourses() {
        fetch('php/courses.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderCourses(data.courses);
                }
            });
    }
    
    function renderCourses(courses) {
        if (!coursesContainer) return;
        coursesContainer.innerHTML = '';
        
        if (courses.length === 0) {
            coursesContainer.innerHTML = '<div class="no-courses"><i class="fas fa-book-open"></i><p>No courses found. Start by adding a new one!</p></div>';
            return;
        }
        
        courses.forEach(course => {
            const courseCard = document.createElement('div');
            courseCard.className = 'course-card';
            courseCard.innerHTML = `
                <div class="course-header">
                    <h3>${course.title}</h3>
                    <span class="course-code">${course.code}</span>
                </div>
                <p class="course-desc">${course.description || 'No description provided for this course.'}</p>
                <div class="course-actions">
                    <a href="classroom.php?course=${course.id}" class="btn enter-btn">Enter Classroom</a>
                    <a href="assignments.php?course=${course.id}" class="btn assignments-btn">View Assignments</a>
                </div>
            `;
            coursesContainer.appendChild(courseCard);
        });
    }
});