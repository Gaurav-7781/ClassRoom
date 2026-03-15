document.addEventListener('DOMContentLoaded', function() {
    const assignmentsContainer = document.getElementById('assignments-container');
    const courseFilter = document.getElementById('course-filter');
    const statusFilter = document.getElementById('status-filter');
    
    // Load data
    fetchAssignments();
    
    // Filter controls
    if (courseFilter) courseFilter.addEventListener('change', fetchAssignments);
    if (statusFilter) statusFilter.addEventListener('change', fetchAssignments);
    
    function fetchAssignments() {
        const course = courseFilter ? courseFilter.value : 'all';
        const status = statusFilter ? statusFilter.value : 'all';
        
        let url = 'php/assignments.php';
        if (course !== 'all') {
            url += `?course_id=${course}`;
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const filtered = data.assignments.filter(a => {
                        return status === 'all' || a.status === status;
                    });
                    renderAssignments(filtered);
                }
            })
            .catch(error => console.error('Error fetching assignments:', error));
    }
    
    function renderAssignments(assignments) {
        if (!assignmentsContainer) return;
        assignmentsContainer.innerHTML = '';
        
        if (assignments.length === 0) {
            assignmentsContainer.innerHTML = '<div class="no-data"><p>No assignments found matching your criteria.</p></div>';
            return;
        }
        
        assignments.forEach(a => {
            const card = document.createElement('div');
            card.className = 'assignment-card auth-card';
            card.style.background = 'white';
            card.style.padding = '20px';
            card.style.marginBottom = '15px';
            card.style.display = 'flex';
            card.style.justifyContent = 'space-between';
            card.style.alignItems = 'center';
            
            const statusColor = a.status === 'pending' ? 'var(--warning)' : 
                                (a.status === 'submitted' ? 'var(--primary)' : 'var(--success)');
            
            card.innerHTML = `
                <div class="assignment-info">
                    <h3 style="margin-bottom: 5px;">${a.title}</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem;">Course: ${a.course_name || a.course} | Due: ${a.due_date || a.dueDate}</p>
                </div>
                <div class="assignment-status" style="text-align: right;">
                    <span style="display: inline-block; padding: 5px 12px; border-radius: 20px; background: ${statusColor}15; color: ${statusColor}; font-weight: 600; font-size: 0.85rem; text-transform: capitalize; margin-bottom: 8px;">${a.status}</span>
                    <div class="actions">
                        <button class="btn btn-primary" style="padding: 8px 16px; font-size: 0.85rem;">${a.status === 'pending' ? 'Submit' : 'View'}</button>
                    </div>
                </div>
            `;
            assignmentsContainer.appendChild(card);
        });
    }
});