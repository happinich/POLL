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

// Fetch results
try {
    // Total count
    $total = $pdo->query("SELECT COUNT(*) FROM survey_responses")->fetchColumn();
    
    // Recent logs
    $responses = $pdo->query("SELECT * FROM survey_responses ORDER BY created_at DESC LIMIT 50")->fetchAll();
    
    // Average score
    $avg_score = $pdo->query("SELECT AVG(recommendation_score) FROM survey_responses")->fetchColumn();
    $avg_score = number_format($avg_score, 1);

    // Grouping for stats (Path)
    $path_stats = $pdo->query("SELECT visit_path, COUNT(*) as count FROM survey_responses GROUP BY visit_path")->fetchAll();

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
    <style>
        .container {
            max-width: 1200px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 1.5rem;
            text-align: center;
            border: 1px solid var(--glass-border);
        }
        .stat-card h4 {
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }
        .stat-card h2 {
            font-size: 3rem;
            color: var(--primary-color);
        }
        .data-table-container {
            overflow-x: auto;
            margin-top: 2rem;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 1rem;
            border: 1px solid var(--glass-border);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--glass-border);
        }
        th {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-muted);
            font-weight: 400;
        }
        .logout-btn {
            float: right;
            padding: 0.5rem 1.5rem;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid #ef4444;
            border-radius: 0.5rem;
            text-decoration: none;
            font-size: 0.9rem;
            margin-top: -3rem;
        }
        .logout-btn:hover {
            background: #ef4444;
            color: white;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
        }
    </style>
</head>
<body>
    <div class="glass-bg"></div>
    <div class="container">
        <header class="admin-header">
            <div>
                <h1>설문 대시보드</h1>
                <p>총 설문 응답: <?= $total ?>건</p>
            </div>
            <a href="?logout=1" class="logout-btn">로그아웃</a>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <h4>총 응답 수</h4>
                <h2><?= $total ?></h2>
            </div>
            <div class="stat-card">
                <h4>평균 추천 점수</h4>
                <h2><?= $avg_score ?></h2>
            </div>
            <div class="stat-card">
                <h4>최근 응답</h4>
                <p style="margin-top: 1rem;"><?= !empty($responses) ? $responses[0]['created_at'] : '없음' ?></p>
            </div>
        </div>

        <h3>최신 응답 목록 (최대 50건)</h3>
        <div class="data-table-container">
            <table>
                <thead>
                    <tr>
                        <th>날짜</th>
                        <th>유입 경로</th>
                        <th>방문 목적</th>
                        <th>첫인상</th>
                        <th>정보 찾기</th>
                        <th>콘텐츠 피드백</th>
                        <th>추천</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($responses as $row): ?>
                        <tr>
                            <td><?= $row['created_at'] ?></td>
                            <td><?= htmlspecialchars($row['visit_path']) ?><?= ($row['visit_path'] == '기타' && !empty($row['visit_path_other'])) ? ' ('.$row['visit_path_other'].')' : '' ?></td>
                            <td><?= htmlspecialchars($row['purpose']) ?></td>
                            <td><?= htmlspecialchars($row['first_impression']) ?></td>
                            <td><?= htmlspecialchars($row['findability']) ?></td>
                            <td class="small-text"><?= nl2br(htmlspecialchars(substr($row['useful_content'], 0, 50))) ?><?= strlen($row['useful_content']) > 50 ? '...' : '' ?></td>
                            <td><strong><?= $row['recommendation_score'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
