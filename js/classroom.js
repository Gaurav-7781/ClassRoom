document.addEventListener('DOMContentLoaded', function() {
    // Classroom specific logic
    console.log('Classroom initialized');

    // Handle Mic Toggle
    const micBtn = document.querySelector('.mic-control');
    if (micBtn) {
        micBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            this.classList.toggle('off');
            if (this.classList.contains('off')) {
                icon.className = 'fas fa-microphone-slash';
                this.style.backgroundColor = 'var(--danger)';
            } else {
                icon.className = 'fas fa-microphone';
                this.style.backgroundColor = 'var(--primary)';
            }
        });
    }

    // Handle Video Toggle
    const videoBtn = document.querySelector('.video-control');
    if (videoBtn) {
        videoBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            this.classList.toggle('off');
            if (this.classList.contains('off')) {
                icon.className = 'fas fa-video-slash';
                this.style.backgroundColor = 'var(--danger)';
            } else {
                icon.className = 'fas fa-video';
                this.style.backgroundColor = 'var(--primary)';
            }
        });
    }

    // Load participants
    loadParticipants();
    
    // Load and poll for chat messages
    loadChatMessages();
    setInterval(loadChatMessages, 5000);
});

function loadParticipants() {
    const list = document.querySelector('.participants-list');
    if (!list) return;

    fetch(`php/courses.php?id=${CURRENT_COURSE_ID}&action=participants`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                list.innerHTML = '';
                data.participants.forEach(p => {
                    const initials = p.name.split(' ').map(n => n[0]).join('').toUpperCase();
                    const item = document.createElement('div');
                    item.className = 'participant';
                    item.innerHTML = `
                        <div class="participant-avatar">${initials}</div>
                        <div class="participant-info">
                            <div class="participant-name">${p.name} ${p.is_you ? '(You)' : ''}</div>
                            <div class="participant-role">${p.role.charAt(0).toUpperCase() + p.role.slice(1)}</div>
                        </div>
                    `;
                    list.appendChild(item);
                });
            }
        });
}

function loadChatMessages() {
    const chatMessages = document.getElementById('chat-messages');
    if (!chatMessages) return;

    fetch('php/chat.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const currentCount = chatMessages.children.length;
                if (data.messages.length > currentCount) {
                    chatMessages.innerHTML = '';
                    data.messages.forEach(msg => {
                        const messageElement = document.createElement('div');
                        messageElement.className = 'message';
                        messageElement.innerHTML = `
                            <div class="message-sender">${msg.name}</div>
                            <div class="message-content">${msg.message}</div>
                            <div class="message-time">${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</div>
                        `;
                        chatMessages.appendChild(messageElement);
                    });
                    chatMessages.scrollTop = chatMessages.scrollHeight;
                }
            }
        });
}
