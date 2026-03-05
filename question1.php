<?php require_once 'includes/header.php'; ?>

<div class="survey-card" id="survey-container">
    <div id="question-view">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <div class="question-text">شلون كانت زيارتك اليوم؟</div>
            <img src="assets/images/logo.png" alt="Haya Logo" class="logo">
        </div>

        <div class="emojis-container" dir="ltr">
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q1'] ?? '') == '1' ? 'selected' : ''; ?>" data-value="1" data-step="1">
                    <img src="assets/images/emoji_sad.png" class="emoji-img" alt="Sad">
                </button>
                <div class="emoji-label"></div>
            </div>
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q1'] ?? '') == '2' ? 'selected' : ''; ?>" data-value="2" data-step="1">
                    <img src="assets/images/Neutral.png" class="emoji-img" alt="Neutral">
                </button>
                <div class="emoji-label"></div>
            </div>
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q1'] ?? '') == '3' ? 'selected' : ''; ?>" data-value="3" data-step="1">
                    <img src="assets/images/Smile.png" class="emoji-img" alt="Happy">
                </button>
                <div class="emoji-label"></div>
            </div>
        </div>
    </div>

    <!-- Progress Dots -->
    <div class="progress-container" dir="ltr">
        <div class="progress-line active"></div>
        <div class="progress-line"></div>
        <div class="progress-line"></div>
        <div class="progress-line"></div>
        <div class="progress-line"></div>
    </div>

    <div class="buttons-container">
        <a href="#" class="btn-custom btn-back" style="visibility: hidden;">
            <i class="bi bi-chevron-right"></i> رجوع
        </a>
        <a href="question2.php" class="btn-custom btn-next" id="next-link">
            التالي <i class="bi bi-chevron-left"></i>
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>