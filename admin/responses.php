<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Filters
$branch_id  = $_GET['branch_id']  ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date']   ?? '';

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
$where_sql = $where_clauses ? "WHERE " . implode(" AND ", $where_clauses) : "";

$query = "SELECT r.*, b.branch_name FROM responses r JOIN branches b ON r.branch_id = b.id $where_sql ORDER BY r.created_at DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$responses = $stmt->fetchAll();

$branches = $pdo->query("SELECT id, branch_name FROM branches ORDER BY branch_name ASC")->fetchAll();

function sentimentHtml($val, $type = 'face')
{
    if ($type === 'face') {
        $map = [
            '3' => '../assets/images/Smile.png',
            '2' => '../assets/images/Neutral.png',
            '1' => '../assets/images/emoji_sad.png',
        ];
    } else {
        // Q4: product availability
        $map = [
            '3' => '../assets/images/Ok.png',
            '2' => '../assets/images/no.png',
            '1' => '../assets/images/Bad.png',
        ];
    }
    if (!isset($map[$val])) return '-';
    return '<img src="' . $map[$val] . '" alt="sentiment" style="width:32px;height:32px;object-fit:contain;">';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جدول الردود - لوحة مؤشرات رضا العملاء</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
</head>

<body>

    <!-- Top Bar -->
    <div class="admin-topbar">
        <span class="topbar-title">لوحة مؤشرات رضا العملاء</span>
        <img src="../assets/images/Haya Logo Vertical.png" alt="Haya Logo" class="topbar-logo">
    </div>

    <!-- Nav Tabs -->
    <nav class="admin-nav">
        <button class="nav-hamburger" id="navHamburger">
            <i class="bi bi-list"></i>
        </button>
        <div class="admin-nav-links" id="navLinks">
            <a href="dashboard.php" class="nav-link">لوحة القيادة</a>
            <a href="responses.php" class="nav-link active">الرسوم البيانية</a>
            <a href="branches.php" class="nav-link">صفحات المستقبل</a>
            <div class="nav-logout">
                <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-left"></i> خروج</a>
            </div>
        </div>
    </nav>

    <div class="admin-content">

        <!-- Section Title -->
        <div class="section-title mb-2">فلتر نطاق التاريخ</div>

        <!-- Filter Bar -->
        <div class="filter-card">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>الى</label>
                    <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">
                </div>
                <div class="filter-group">
                    <label>من</label>
                    <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>">
                </div>
                <div class="filter-group">
                    <label>الفرع</label>
                    <select name="branch_id">
                        <option value="">الكل</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?php echo $b['id']; ?>" <?php echo $branch_id == $b['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($b['branch_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-apply"><i class="bi bi-funnel"></i> بحث</button>
                    <a href="responses.php" class="btn-reset"><i class="bi bi-arrow-counterclockwise"></i> اعادة تعيين</a>
                </div>
            </form>
        </div>

        <!-- Table Section Header -->
        <div class="table-section-header">
            <a href="export_csv.php?<?php echo http_build_query($_GET); ?>" class="btn-export">
                <i class="bi bi-download"></i> تصدير الى...
            </a>
            <div class="section-title mb-0">جدول الردود</div>
        </div>

        <!-- Responses Table -->
        <div class="table-card">
            <?php if (count($responses) > 0): ?>
                <table class="responses-table">
                    <thead>
                        <tr>
                            <th>التاريخ والوقت</th>
                            <th>الفرع</th>
                            <th>تقييم الزيارة</th>
                            <th>وقت الانتظار</th>
                            <th>تعاون الموظفين</th>
                            <th>توفر المنتجات</th>
                            <th>رقم الموبايل</th>
                            <th>تعليق</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($responses as $row): ?>
                            <tr>
                                <td class="text-muted" style="font-size:12px; white-space:nowrap;">
                                    <?php echo date('Y-m-d', strtotime($row['created_at'])); ?><br>
                                    <?php echo date('H:i', strtotime($row['created_at'])); ?>
                                </td>
                                <td><?php echo htmlspecialchars($row['branch_name']); ?></td>
                                <td><?php echo sentimentHtml($row['question_1_answer'], 'face'); ?></td>
                                <td><?php echo sentimentHtml($row['question_3_answer'], 'face'); ?></td>
                                <td><?php echo sentimentHtml($row['question_2_answer'], 'face'); ?></td>
                                <td><?php echo sentimentHtml($row['question_4_answer'], 'product'); ?></td>
                                <td style="direction:ltr;"><?php echo htmlspecialchars($row['phone'] ?: '-'); ?></td>
                                <td class="comment-cell"><?php echo htmlspecialchars($row['comment'] ?: '-'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-3">لا توجد ردود تطابق معايير البحث.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hamburger Menu Toggle
        document.getElementById('navHamburger').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('open');
        });
    </script>
</body>

</html>