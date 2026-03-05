<?php
session_start();
require_once '../includes/db.php';

// Check if logged in
if (!isset($_SESSION['admin_id'])) {
    exit("Unauthorized");
}

// Filters
$branch_id = $_GET['branch_id'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$where_clauses = [];
$params = [];

if ($branch_id) {
    $where_clauses[] = "r.branch_id = ?";
    $params[] = $branch_id;
}
if ($start_date) {
    $where_clauses[] = "DATE(r.created_at) >= ?";
    $params[] = $start_date;
}
if ($end_date) {
    $where_clauses[] = "DATE(r.created_at) <= ?";
    $params[] = $end_date;
}

$where_sql = count($where_clauses) > 0 ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Fetch data
$query = "SELECT r.created_at, b.branch_name, r.question_1_answer, r.question_2_answer, r.question_3_answer, r.question_4_answer, r.comment, r.phone 
          FROM responses r 
          JOIN branches b ON r.branch_id = b.id 
          $where_sql 
          ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Send CSV headers
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=pharmacy_feedback_' . date('Y-m-d') . '.csv');

$output = fopen('php://output', 'w');

// Add BOM for Excel UTF-8 support
fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

// Header row
fputcsv($output, ['Date', 'Branch', 'Q1 (Rating)', 'Q2 (Rating)', 'Q3 (Rating)', 'Q4 (Rating)', 'Comment', 'Phone']);

// Data rows
foreach ($data as $row) {
    fputcsv($output, $row);
}

fclose($output);
exit();
