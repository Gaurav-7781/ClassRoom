document.addEventListener('DOMContentLoaded', function() {
    const tableBody = document.querySelector('#grades-table tbody');
    const overallGrade = document.getElementById('overall-grade');
    const completedBar = document.getElementById('completed-bar');
    const completedText = document.getElementById('completed-text');
    
    fetchGrades();
    
    function fetchGrades() {
        fetch('php/grades.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderGrades(data.grades, data.stats);
                }
            })
            .catch(error => console.error('Error fetching grades:', error));
    }
    
    function renderGrades(grades, stats) {
        if (!tableBody) return;
        tableBody.innerHTML = '';
        
        if (grades.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" style="padding: 20px; text-align: center; color: var(--text-light);">No grades recorded yet.</td></tr>';
        } else {
            grades.forEach(g => {
                const tr = document.createElement('tr');
                tr.style.borderBottom = '1px solid #eee';
                
                const status = g.grade !== null ? 'Graded' : 'Submitted';
                const statusColor = status === 'Graded' ? 'var(--success)' : 'var(--primary)';
                const gradeValue = g.grade !== null ? `${g.grade}/${g.max_score}` : '-';
                
                tr.innerHTML = `
                    <td style="padding: 15px;">${g.course_title}</td>
                    <td style="padding: 15px;">${g.assignment_title}</td>
                    <td style="padding: 15px;">${new Date(g.due_date).toLocaleDateString()}</td>
                    <td style="padding: 15px;"><span style="color: ${statusColor}; font-weight: 600;">${status}</span></td>
                    <td style="padding: 15px; font-weight: 700;">${gradeValue}</td>
                    <td style="padding: 15px;"><button class="btn btn-outline" style="padding: 5px 12px; font-size: 0.8rem;">Details</button></td>
                `;
                tableBody.appendChild(tr);
            });
        }
        
        // Update summary
        if (overallGrade && stats) {
            const avg = Math.round(stats.average || 0);
            overallGrade.querySelector('span').textContent = `${avg}%`;
        }
        
        if (completedBar && stats) {
            const percent = stats.total > 0 ? (stats.graded / stats.total * 100) : 0;
            completedBar.style.width = `${percent}%`;
        }
        
        if (completedText && stats) {
            completedText.textContent = `${stats.graded}/${stats.total} Assignments Graded`;
        }
    }
});