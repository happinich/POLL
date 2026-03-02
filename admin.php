<?php
session_start();
require_once 'config.php';

// Simple authentication
$admin_passwords = ['cZaRY5Y4FB/k', '2026'];

if (isset($_POST['password'])) {
    if (in_array($_POST['password'], $admin_passwords)) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $error = "비밀번호가 틀렸습니다.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if (!isset($_SESSION['admin_logged_in'])) {
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>관리자 로그인</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .login-box {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="glass-bg"></div>
    <div class="container login-box">
        <h1>관리자 모드</h1>
        <p>비밀번호를 입력하여 대시보드에 접근하세요.</p>
        <form method="POST">
            <div class="form-group">
                <input type="password" name="password" placeholder="비밀번호" class="styled-select" required style="margin-top: 1.5rem; text-align: center;">
                <?php if(isset($error)): ?><p style="color: #ef4444; margin-top: 5px;"><?= $error ?></p><?php endif; ?>
            </div>
            <button type="submit" class="submit-btn" style="width: auto; padding: 0.8rem 3rem;">로그인</button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// Fetch results for Dashboard
try {
    // 1. Basic Stats
    $total = $pdo->query("SELECT COUNT(*) FROM survey_responses")->fetchColumn();
    $avg_score = $pdo->query("SELECT AVG(recommendation_score) FROM survey_responses")->fetchColumn();
    $avg_score = number_format($avg_score, 1);

    // 2. Data for Charts
    // Visit Path Stats
    $path_stats = $pdo->query("SELECT visit_path as label, COUNT(*) as count FROM survey_responses GROUP BY visit_path")->fetchAll();
    
    // First Impression Stats
    $impression_stats = $pdo->query("SELECT first_impression as label, COUNT(*) as count FROM survey_responses GROUP BY first_impression")->fetchAll();

    // Findability Stats
    $find_stats = $pdo->query("SELECT findability as label, COUNT(*) as count FROM survey_responses GROUP BY findability")->fetchAll();

    // Recommendation Score Stats (NPS)
    $nps_stats = $pdo->query("SELECT recommendation_score as label, COUNT(*) as count FROM survey_responses GROUP BY recommendation_score ORDER BY recommendation_score ASC")->fetchAll();

    // Recent Responses
    $responses = $pdo->query("SELECT * FROM survey_responses ORDER BY created_at DESC LIMIT 50")->fetchAll();

} catch (PDOException $e) {
    die("오류: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>설문 관리 대시보드</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .container { max-width: 1400px; padding: 1rem 2rem; }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 1rem;
            border-radius: 1.2rem;
            text-align: center;
            border: 1px solid var(--glass-border);
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card h4 { color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.2rem; }
        .stat-card h2 { font-size: 2rem; color: var(--primary-color); }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .chart-box {
            background: rgba(255, 255, 255, 0.03);
            padding: 1.2rem;
            border-radius: 1.5rem;
            border: 1px solid var(--glass-border);
            min-height: 280px; /* Reduced height */
            height: 300px;
        }
        .chart-box h3 { margin-bottom: 1rem; font-size: 1.1rem; font-weight: 600; color: #818cf8; }

        .data-table-container {
            margin-top: 1rem;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 1.2rem;
            border: 1px solid var(--glass-border);
            overflow-y: auto;
            max-height: 400px; /* Scrollable table */
        }
        table { width: 100%; border-collapse: collapse; font-size: 0.9rem; }
        th, td { padding: 0.8rem 1rem; text-align: left; border-bottom: 1px solid var(--glass-border); }
        th { background: rgba(255, 255, 255, 0.07); color: var(--text-muted); font-weight: 600; position: sticky; top: 0; z-index: 10; }
        tr:hover { background: rgba(255, 255, 255, 0.02); }

        .score-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 2rem;
            font-weight: 700;
            background: var(--primary-color);
            font-size: 0.85rem;
        }

        .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .admin-header h1 { font-size: 2rem; }
        .logout-btn {
            padding: 0.5rem 1.2rem;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid #ef4444;
            border-radius: 0.6rem;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .logout-btn:hover { background: #ef4444; color: white; }

        @media (max-width: 768px) {
            .charts-grid { grid-template-columns: 1fr; }
            .container { padding: 1rem; }
        }
    </style>
</head>
<body>
    <div class="glass-bg"></div>
    <div class="container">
        <header class="admin-header">
            <div>
                <h1 style="background: linear-gradient(to right, #818cf8, #c084fc); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Insight Dashboard</h1>
                <p>실시간 방문자 피드백 데이터 센터</p>
            </div>
            <a href="?logout=1" class="logout-btn">로그아웃</a>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Feedbacks</h4>
                <h2><?= $total ?></h2>
            </div>
            <div class="stat-card">
                <h4>Avg. NPS Score</h4>
                <h2><?= $avg_score ?></h2>
            </div>
            <div class="stat-card">
                <h4>Latest Entry</h4>
                <p style="margin-top: 0.5rem; color: #818cf8;"><?= !empty($responses) ? date('m/d H:i', strtotime($responses[0]['created_at'])) : '-' ?></p>
            </div>
        </div>

        <div class="charts-grid">
            <div class="chart-box">
                <h3>방문 경로 분포</h3>
                <canvas id="pathChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>사이트 첫인상 평가</h3>
                <canvas id="impressionChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>사이트 탐색 용이성</h3>
                <canvas id="findabilityChart"></canvas>
            </div>
            <div class="chart-box">
                <h3>추천 점수 추이 (0-10)</h3>
                <canvas id="npsChart"></canvas>
            </div>
        </div>

        <div class="table-header" style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
            <h3>Raw Feedback Data</h3>
            <span style="color: var(--text-muted); font-size: 0.9rem;">최신 응답 50건 표시</span>
        </div>
        
        <div class="data-table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Visit Path</th>
                        <th>First Impression</th>
                        <th>Findability</th>
                        <th>Content Feedback</th>
                        <th>NPS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($responses as $row): ?>
                        <tr>
                            <td style="font-size: 0.85rem; color: var(--text-muted);"><?= date('y-m-d H:i', strtotime($row['created_at'])) ?></td>
                            <td><?= htmlspecialchars($row['visit_path']) ?></td>
                            <td><?= htmlspecialchars($row['first_impression']) ?></td>
                            <td><?= htmlspecialchars($row['findability']) ?></td>
                            <td title="<?= htmlspecialchars($row['useful_content']) ?>">
                                <?= nl2br(htmlspecialchars(mb_strimwidth($row['useful_content'], 0, 60, "..."))) ?>
                            </td>
                            <td><span class="score-badge"><?= $row['recommendation_score'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Common chart options
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { color: '#94a3b8', font: { family: 'Outfit' } } }
            }
        };

        // 1. Visit Path Chart (Doughnut)
        new Chart(document.getElementById('pathChart'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($path_stats, 'label')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($path_stats, 'count')) ?>,
                    backgroundColor: ['#6366f1', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#64748b'],
                    borderWidth: 0
                }]
            },
            options: chartOptions
        });

        // 2. Impression Chart (Bar)
        new Chart(document.getElementById('impressionChart'), {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($impression_stats, 'label')) ?>,
                datasets: [{
                    label: '응답 수',
                    data: <?= json_encode(array_column($impression_stats, 'count')) ?>,
                    backgroundColor: 'rgba(129, 140, 248, 0.6)',
                    borderColor: '#818cf8',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { display: false }, ticks: { color: '#94a3b8' } }
                }
            }
        });

        // 3. Findability Chart (Pie)
        new Chart(document.getElementById('findabilityChart'), {
            type: 'pie',
            data: {
                labels: <?= json_encode(array_column($find_stats, 'label')) ?>,
                datasets: [{
                    data: <?= json_encode(array_column($find_stats, 'count')) ?>,
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444', '#64748b'],
                    borderWidth: 0
                }]
            },
            options: chartOptions
        });

        // 4. NPS Chart (Line)
        new Chart(document.getElementById('npsChart'), {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($nps_stats, 'label')) ?>,
                datasets: [{
                    label: '점수별 비중',
                    data: <?= json_encode(array_column($nps_stats, 'count')) ?>,
                    borderColor: '#c084fc',
                    backgroundColor: 'rgba(192, 132, 252, 0.2)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#c084fc'
                }]
            },
            options: {
                ...chartOptions,
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } },
                    x: { grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { color: '#94a3b8' } }
                }
            }
        });
    </script>
</body>
</html>
