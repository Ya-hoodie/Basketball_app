document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('stat-form');
    const madeInput = document.getElementById('shots-made');
    const attemptedInput = document.getElementById('shots-attempted');
    const livePercentage = document.getElementById('live-percentage');
    const formMessage = document.getElementById('form-message');
    const statsContainer = document.getElementById('stats-container');
    const submitBtn = document.getElementById('submit-btn');

    // Calculate percentage dynamically
    function updatePercentage() {
        const made = parseInt(madeInput.value) || 0;
        const attempted = parseInt(attemptedInput.value) || 0;

        if (attempted === 0 || made > attempted) {
            livePercentage.textContent = '0%';
            return;
        }

        const percentage = Math.round((made / attempted) * 100);
        livePercentage.textContent = `${percentage}%`;
        
        // Dynamic color feedback based on performance
        if (percentage >= 50) {
            livePercentage.style.color = 'var(--primary-color)';
        } else {
            livePercentage.style.color = '#ef4444'; // Red-ish for poor performance
        }
    }

    madeInput.addEventListener('input', updatePercentage);
    attemptedInput.addEventListener('input', updatePercentage);

    // Handle form submission via AJAX
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const made = parseInt(madeInput.value) || 0;
        const attempted = parseInt(attemptedInput.value) || 0;

        // Validation
        if (attempted === 0) {
            showMessage('Attempts must be greater than 0', 'error');
            return;
        }
        if (made > attempted) {
            showMessage('Shots made cannot exceed attempts', 'error');
            return;
        }

        const formData = new FormData(form);

        // Visual feedback during submission
        const originalBtnText = submitBtn.textContent;
        submitBtn.textContent = 'Saving...';
        submitBtn.disabled = true;

        fetch('process.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showMessage('Session logged successfully!', 'success');
                form.reset();
                livePercentage.textContent = '0%';
                livePercentage.style.color = 'var(--primary-color)';
                
                // Update stats list with the new data
                renderStats(data.data);
            } else {
                showMessage(data.message || 'Error saving data', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('A network error occurred.', 'error');
        })
        .finally(() => {
            submitBtn.textContent = originalBtnText;
            submitBtn.disabled = false;
        });
    });

    function showMessage(msg, type) {
        formMessage.textContent = msg;
        formMessage.className = type === 'success' ? 'msg-success' : 'msg-error';
        formMessage.style.display = 'block';

        setTimeout(() => {
            formMessage.style.display = 'none';
        }, 3000);
    }

    function renderStats(statsArray) {
        if (!statsArray || statsArray.length === 0) {
            statsContainer.innerHTML = '<p class="no-stats">No sessions logged yet.</p>';
            return;
        }

        statsContainer.innerHTML = '';
        // Stats are already reversed in PHP or we can reverse here if needed
        // Assuming PHP sends the updated array (newest first might be better, let's reverse)
        const reversedStats = [...statsArray].reverse();

        reversedStats.forEach(stat => {
            const card = document.createElement('div');
            card.className = 'stat-card';
            card.innerHTML = `
                <div class="stat-info">
                    <h3>${escapeHTML(stat.name)}</h3>
                    <span class="shot-type-badge">${escapeHTML(stat.type)}</span>
                    <small class="date">${escapeHTML(stat.date)}</small>
                </div>
                <div class="stat-numbers">
                    <div class="ratio">${stat.made}/${stat.attempted}</div>
                    <div class="percent">${stat.percentage}%</div>
                </div>
            `;
            statsContainer.appendChild(card);
        });
    }

    function escapeHTML(str) {
        return str.replace(/[&<>'"]/g, 
            tag => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#39;',
                '"': '&quot;'
            }[tag] || tag)
        );
    }
});
