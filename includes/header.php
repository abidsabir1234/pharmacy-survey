<?php
session_start();
if (isset($_GET['branch'])) {
    $_SESSION['branch_slug'] = $_GET['branch'];
}
$branch_slug = $_SESSION['branch_slug'] ?? 'main-branch';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Survey</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts: Tajawal -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=11">
</head>

<body>
    <!-- Background Patterns -->
    <img src="assets/images/pattern1.png" alt="" style="position:fixed;top:0;left:0;width:320px;height:420px;opacity:0.35;z-index:1;pointer-events:none;object-fit:contain;">
    <img src="assets/images/pattern1.png" alt="" style="position:fixed;top:0;right:0;width:320px;height:420px;opacity:0.35;z-index:1;pointer-events:none;object-fit:contain;transform:scaleX(-1);">
    <img src="assets/images/pattern2.png" alt="" style="position:fixed;bottom:0;left:0;width:320px;height:420px;opacity:0.35;z-index:1;pointer-events:none;object-fit:contain;transform:scaleY(-1);">
    <img src="assets/images/pattern2.png" alt="" style="position:fixed;bottom:0;right:0;width:320px;height:420px;opacity:0.35;z-index:1;pointer-events:none;object-fit:contain;transform:scale(-1,-1);">

    <h1 class="header-title">شاركنا رأيك</h1>