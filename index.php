<?php
session_start();
$branch = $_GET['branch'] ?? 'main-branch';
header("Location: question1.php?branch=" . urlencode($branch));
exit();
