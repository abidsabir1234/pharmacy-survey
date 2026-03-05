document.addEventListener('DOMContentLoaded', function () {
    const emojiButtons = document.querySelectorAll('.emoji-btn');
    const submitBtn = document.getElementById('submit-btn');

    // Emoji Selection & Auto-Advance
    emojiButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const value = this.getAttribute('data-value');
            const step = this.getAttribute('data-step');

            // Visual highlight
            emojiButtons.forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');

            // Save to session via AJAX
            saveProgress(step, value, () => {
                // Auto-advance
                setTimeout(() => {
                    const nextStep = parseInt(step) + 1;
                    if (nextStep <= 4) {
                        window.location.href = `question${nextStep}.php`;
                    } else if (nextStep === 5) {
                        window.location.href = `comments.php`;
                    }
                }, 300);
            });
        });
    });

    // Final Submission
    if (submitBtn) {
        submitBtn.addEventListener('click', function () {
            const comment = document.getElementById('comment-input').value;
            const phone = document.getElementById('phone-input').value;

            // Save final bits to session first (optional but good)
            saveProgress('comment', comment, () => {
                saveProgress('phone', phone, () => {
                    submitFinalData();
                });
            });
        });
    }

    function saveProgress(key, value, callback) {
        const formData = new FormData();
        formData.append('key', key);
        formData.append('value', value);

        fetch('save_progress.php', {
            method: 'POST',
            body: formData
        })
            .then(() => {
                if (callback) callback();
            })
            .catch(err => console.error('Save failed', err));
    }

    function submitFinalData() {
        fetch('submit_survey.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' }
        })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    window.location.href = 'thank_you.php';
                } else {
                    alert("Error: " + res.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert("حدث خطأ أثناء الإرسال");
            });
    }
});
