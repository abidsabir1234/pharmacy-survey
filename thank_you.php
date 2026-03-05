<?php
// thank_you.php
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شكراً لك - Pharmacy Survey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=5">
</head>

<body class="d-flex align-items-center justify-content-center">
    <!-- Background Patterns -->
    <div class="bg-pattern pattern-top-left"></div>
    <div class="bg-pattern pattern-top-right"></div>
    <div class="bg-pattern pattern-bottom-left"></div>
    <div class="bg-pattern pattern-bottom-right"></div>

    <div class="text-center">
        <!-- Vertical Logo -->
        <div class="mb-5">
            <img src="assets/images/Haya Logo Vertical.png" alt="Haya Logo" class="logo-vertical" style="width: 140px;">
        </div>

        <!-- Large Thanks Text -->
        <h1 style="color: #c09068; font-size: 80px; font-weight: 700; margin-bottom: 20px;">شكراً لك</h1>

        <!-- Subtitle -->
        <p style="color: #c09068; font-size: 24px; font-weight: 500;">شريكك لحياة صحية</p>
    </div>

    <script>
        // Auto redirect back to survey after 10 seconds
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 10000);
    </script>
</body>

</html>