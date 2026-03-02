<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $visit_path = $_POST['visit_path'] ?? '';
    $visit_path_other = $_POST['visit_path_other'] ?? '';
    $purpose = isset($_POST['purpose']) ? implode(', ', $_POST['purpose']) : '';
    $first_impression = $_POST['first_impression'] ?? '';
    $findability = $_POST['findability'] ?? '';
    $useful_content = $_POST['useful_content'] ?? '';
    $desired_features = isset($_POST['desired_features']) ? implode(', ', $_POST['desired_features']) : '';
    $desired_features_other = $_POST['desired_features_other'] ?? '';
    $recommendation_score = $_POST['recommendation_score'] ?? 0;

    try {
        $stmt = $pdo->prepare("INSERT INTO survey_responses (
            visit_path, 
            visit_path_other, 
            purpose, 
            first_impression, 
            findability, 
            useful_content, 
            desired_features, 
            desired_features_other, 
            recommendation_score
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $visit_path,
            $visit_path_other,
            $purpose,
            $first_impression,
            $findability,
            $useful_content,
            $desired_features,
            $desired_features_other,
            $recommendation_score
        ]);

        $success = true;
    } catch (PDOException $e) {
        $success = false;
        $error = "DB 오류: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>제출 완료</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        .msg-container {
            text-align: center;
        }
        .icon {
            font-size: 5rem;
            margin-bottom: 2rem;
            display: inline-block;
        }
        .btn-home {
            display: inline-block;
            margin-top: 2rem;
            padding: 0.8rem 2rem;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid var(--glass-border);
            border-radius: 0.8rem;
            color: white;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-home:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: white;
        }
    </style>
</head>
<body>
    <div class="glass-bg"></div>
    <div class="container msg-container">
        <?php if ($success): ?>
            <span class="icon">✨</span>
            <h2>설문이 성공적으로 제출되었습니다!</h2>
            <p>보내주신 소중한 의견은 더 좋은 서비스를 위해 잘 활용하도록 하겠습니다.</p>
            <a href="index.php" class="btn-home">돌아가기</a>
        <?php else: ?>
            <span class="icon">⚠️</span>
            <h2>제출 중에 오류가 발생했습니다.</h2>
            <p><?= htmlspecialchars($error) ?></p>
            <a href="index.php" class="btn-home">다시 시도</a>
        <?php endif; ?>
    </div>
</body>
</html>
