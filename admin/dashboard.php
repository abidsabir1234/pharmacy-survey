<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Filters
$branch_id = $_GET['branch_id'] ?? '';
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

$where_clauses = [];
$params = [];
if ($branch_id) {
    $where_clauses[] = "branch_id = ?";
    $params[] = $branch_id;
}
if ($start_date) {
    $where_clauses[] = "DATE(created_at) >= ?";
    $params[] = $start_date;
}
if ($end_date) {
    $where_clauses[] = "DATE(created_at) <= ?";
    $params[] = $end_date;
}
$where_sql = $where_clauses ? "WHERE " . implode(" AND ", $where_clauses) : "";

// Stats
$total_stmt = $pdo->prepare("SELECT COUNT(*) FROM responses $where_sql");
$total_stmt->execute($params);
$total_responses = $total_stmt->fetchColumn();

$today_stmt = $pdo->prepare("SELECT COUNT(*) FROM responses " . ($where_sql ? $where_sql . " AND " : "WHERE ") . "DATE(created_at) = CURDATE()");
$today_stmt->execute($params);
$today_responses = $today_stmt->fetchColumn();

// Happy (3) / Neutral (2) / Bad (1) totals across all 4 questions
$sentiments = ['happy' => 0, 'neutral' => 0, 'bad' => 0];
for ($i = 1; $i <= 4; $i++) {
    $s = $pdo->prepare("SELECT question_{$i}_answer as val, COUNT(*) as cnt FROM responses $where_sql GROUP BY question_{$i}_answer");
    $s->execute($params);
    foreach ($s->fetchAll() as $r) {
        if ($r['val'] == 3) $sentiments['happy']  += $r['cnt'];
        if ($r['val'] == 2) $sentiments['neutral'] += $r['cnt'];
        if ($r['val'] == 1) $sentiments['bad']     += $r['cnt'];
    }
}

// Chart data per question
$chart_data = [];
for ($i = 1; $i <= 4; $i++) {
    $q = $pdo->prepare("SELECT question_{$i}_answer as val, COUNT(*) as count FROM responses $where_sql GROUP BY question_{$i}_answer");
    $q->execute($params);
    $counts = ['1' => 0, '2' => 0, '3' => 0];
    foreach ($q->fetchAll() as $r) $counts[$r['val']] = (int)$r['count'];
    $chart_data[$i] = array_values($counts);
}

$branches = $pdo->query("SELECT id, branch_name FROM branches ORDER BY branch_name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة مؤشرات رضا العملاء</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/admin-style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">لوحة القيادة</a>
            <a href="responses.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'responses.php' ? 'active' : ''; ?>">الرسوم البيانية</a>
            <a href="branches.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'branches.php' ? 'active' : ''; ?>">صفحات المستقبل</a>
            <div class="nav-logout">
                <a href="logout.php" class="btn-logout">
                    <i class="bi bi-box-arrow-left"></i> خروج
                </a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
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
                    <a href="dashboard.php" class="btn-reset"><i class="bi bi-arrow-counterclockwise"></i> اعادة تعيين</a>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="summary-card">
                <div class="card-info">
                    <div class="card-label">إجمالي الردود</div>
                    <div class="card-value"><?php echo $total_responses; ?></div>
                </div>
                <div class="card-icon">
                    <i class="bi bi-envelope-paper" style="font-size:36px; color:#c09068;"></i>
                </div>
            </div>
            <div class="summary-card">
                <div class="card-info">
                    <div class="card-label">عدد التقييمات السيئة</div>
                    <div class="card-value"><?php echo str_pad($sentiments['bad'], 2, '0', STR_PAD_LEFT); ?></div>
                </div>
                <div class="card-icon">
                    <img src="../assets/images/emoji_sad.png" style="width:40px;height:40px;object-fit:contain;">
                </div>
            </div>
            <div class="summary-card">
                <div class="card-info">
                    <div class="card-label">عدد التقييمات المحايدة</div>
                    <div class="card-value"><?php echo str_pad($sentiments['neutral'], 2, '0', STR_PAD_LEFT); ?></div>
                </div>
                <div class="card-icon">
                    <img src="../assets/images/Neutral.png" style="width:40px;height:40px;object-fit:contain;">
                </div>
            </div>
            <div class="summary-card">
                <div class="card-info">
                    <div class="card-label">عدد التقييمات السعيدة</div>
                    <div class="card-value"><?php echo str_pad($sentiments['happy'], 2, '0', STR_PAD_LEFT); ?></div>
                </div>
                <div class="card-icon">
                    <img src="../assets/images/Smile.png" style="width:40px;height:40px;object-fit:contain;">
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <h6>شلون كانت زيارتك اليوم؟</h6>
                <canvas id="chart-q1" height="180"></canvas>
            </div>
            <div class="chart-card">
                <h6>كيف تقيّم وقت الانتظار؟</h6>
                <canvas id="chart-q2" height="180"></canvas>
            </div>
            <div class="chart-card">
                <h6>شلون كان تعاون الموظفين وياك؟</h6>
                <canvas id="chart-q3" height="180"></canvas>
            </div>
            <div class="chart-card">
                <h6>هل كانت المنتجات متوفّرة؟</h6>
                <canvas id="chart-q4" height="180"></canvas>
            </div>
        </div>

    </div>

    <script>
        const chartColors = ['#dc3545', '#ffc107', '#015645'];
        const IMG_SIZE = 32;

        function loadImg(src) {
            const img = new Image();
            img.src = src;
            return img;
        }

        // Face emoji images (Q1, Q2, Q3): Bad, Neutral, Happy
        const faceImgs = [
            loadImg('../assets/images/emoji_sad.png'),
            loadImg('../assets/images/Neutral.png'),
            loadImg('../assets/images/Smile.png')
        ];

        // Product availability images (Q4): Bad, Some, Yes
        const productImgs = [
            loadImg('../assets/images/Bad.png'),
            loadImg('../assets/images/no.png'),
            loadImg('../assets/images/Ok.png')
        ];

        // Custom plugin: draws emoji images below each bar on X-axis
        function emojiAxisPlugin(imgs) {
            return {
                id: 'emojiAxis_' + Math.random(),
                afterDraw(chart) {
                    const ctx = chart.ctx;
                    const xAxis = chart.scales.x;
                    const bottom = chart.chartArea.bottom;
                    xAxis.ticks.forEach((tick, i) => {
                        const x = xAxis.getPixelForTick(i);
                        const img = imgs[i];
                        if (img && img.complete) {
                            ctx.drawImage(img, x - IMG_SIZE / 2, bottom + 8, IMG_SIZE, IMG_SIZE);
                        }
                    });
                }
            };
        }

        function makeChart(id, data, imgs) {
            new Chart(document.getElementById(id), {
                type: 'bar',
                data: {
                    labels: ['', '', ''], // Empty — images drawn by plugin
                    datasets: [{
                        data: data,
                        backgroundColor: chartColors,
                        borderRadius: 6,
                        barThickness: 34
                    }]
                },
                options: {
                    responsive: true,
                    layout: {
                        padding: {
                            bottom: IMG_SIZE + 12
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                color: '#f0ece6'
                            }
                        },
                        x: {
                            ticks: {
                                display: false
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                },
                plugins: [emojiAxisPlugin(imgs)]
            });
        }

        makeChart('chart-q1', <?php echo json_encode($chart_data[1]); ?>, faceImgs);
        makeChart('chart-q2', <?php echo json_encode($chart_data[2]); ?>, faceImgs);
        makeChart('chart-q3', <?php echo json_encode($chart_data[3]); ?>, faceImgs);
        makeChart('chart-q4', <?php echo json_encode($chart_data[4]); ?>, productImgs);

        // Hamburger Menu Toggle
        document.getElementById('navHamburger').addEventListener('click', function() {
            document.getElementById('navLinks').classList.toggle('open');
        });
    </script>

</body>

</html>