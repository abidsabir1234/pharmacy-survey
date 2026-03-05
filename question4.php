<?php require_once 'includes/header.php'; ?>

<div class="survey-card" id="survey-container">
    <div id="question-view">
        <div class="card-header-custom d-flex justify-content-between align-items-center">
            <div class="question-text">هل كانت المنتجات متوفّرة؟</div>
            <img src="assets/images/logo.png" alt="Haya Logo" class="logo">
        </div>

        <div class="emojis-container" dir="ltr">
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q4'] ?? '') == '1' ? 'selected' : ''; ?>" data-value="1" data-step="4">
                    <img src="assets/images/Bad.png" class="emoji-img" alt="Sad">
                </button>
                <div class="emoji-label">لا، مو متوفّرة</div>
            </div>
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q4'] ?? '') == '2' ? 'selected' : ''; ?>" data-value="2" data-step="4">
                    <img src="assets/images/no.png" class="emoji-img" alt="Neutral">
                </button>
                <div class="emoji-label">بعضها متوفر</div>
            </div>
            <div class="emoji-wrapper">
                <button class="emoji-btn <?php echo ($_SESSION['q4'] ?? '') == '3' ? 'selected' : ''; ?>" data-value="3" data-step="4">
                    <img src="assets/images/Ok.png" class="emoji-img" alt="Happy">
                </button>
                <div class="emoji-label">إي، متوفّرة</div>
            </div>
        </div>
    </div>

    <!-- Progress Dots -->
    <div class="progress-container" dir="ltr">
        <div class="progress-line active"></div>
        <div class="progress-line active"></div>
        <div class="progress-line active"></div>
        <div class="progress-line active"></div>
        <div class="progress-line"></div>
    </div>

    <div class="buttons-container">
        <a href="question3.php" class="btn-custom btn-back">
            <i class="bi bi-chevron-right"></i> رجوع
        </a>
        <a href="comments.php" class="btn-custom btn-next" id="next-link">
            التالي <i class="bi bi-chevron-left"></i>
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>