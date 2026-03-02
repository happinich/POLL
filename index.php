<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>홈페이지 방문 피드백</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="glass-bg"></div>
    <div class="container">
        <header>
            <h1>홈페이지 방문 피드백</h1>
            <p>소중한 시간 내어 피드백 주셔서 감사합니다. 여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST" id="surveyForm">
            <!-- 1. Visit Path -->
            <div class="form-group">
                <h3>1. 어떤 경로로 이 사이트를 방문하셨나요?</h3>
                <div class="options-grid">
                    <label class="radio-card">
                        <input type="radio" name="visit_path" value="검색 엔진 (Google, Naver 등)" required>
                        <span class="card-content">검색 엔진</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="visit_path" value="SNS (Instagram, Facebook, Threads 등)">
                        <span class="card-content">SNS</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="visit_path" value="지인 추천">
                        <span class="card-content">지인 추천</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="visit_path" value="포트폴리오/작품 링크">
                        <span class="card-content">포트폴리오</span>
                    </label>
                    <label class="radio-card">
                        <input type="radio" name="visit_path" value="우연히 발견">
                        <span class="card-content">우연히 발견</span>
                    </label>
                    <div class="other-container">
                        <label class="radio-card">
                            <input type="radio" name="visit_path" value="기타">
                            <span class="card-content">기타</span>
                        </label>
                        <input type="text" name="visit_path_other" placeholder="직접 입력" class="other-input">
                    </div>
                </div>
            </div>

            <!-- 2. Purpose -->
            <div class="form-group">
                <h3>2. 어떤 정보를 찾으러 오셨나요? (중복 선택 가능)</h3>
                <div class="options-grid">
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="바이브 코딩 학습 자료">
                        <span class="card-content">바이브 코딩 학습 자료</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="디자인/일러스트 작품">
                        <span class="card-content">디자인/일러스트 작품</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="강의/워크샵 정보">
                        <span class="card-content">강의/워크샵 정보</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="교수/전문가 프로필">
                        <span class="card-content">교수/전문가 프로필</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="프로젝트 협업 문의">
                        <span class="card-content">프로젝트 협업 문의</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="purpose[]" value="그냥 둘러보기">
                        <span class="card-content">그냥 둘러보기</span>
                    </label>
                </div>
            </div>

            <!-- 3. First Impression -->
            <div class="form-group">
                <h3>3. 사이트의 첫인상은 어떠셨나요?</h3>
                <div class="rating-scale">
                    <label class="rating-item">
                        <input type="radio" name="first_impression" value="매우 인상적이고 독창적" required>
                        <span class="emoji">😍</span>
                        <span class="label">독창적</span>
                    </label>
                    <label class="rating-item">
                        <input type="radio" name="first_impression" value="깔끔하고 전문적">
                        <span class="emoji">😊</span>
                        <span class="label">전문적</span>
                    </label>
                    <label class="rating-item">
                        <input type="radio" name="first_impression" value="평범하지만 무난함">
                        <span class="emoji">😐</span>
                        <span class="label">무난함</span>
                    </label>
                    <label class="rating-item">
                        <input type="radio" name="first_impression" value="약간 혼란스러움">
                        <span class="emoji">😕</span>
                        <span class="label">혼란</span>
                    </label>
                    <label class="rating-item">
                        <input type="radio" name="first_impression" value="개선이 많이 필요함">
                        <span class="emoji">😞</span>
                        <span class="label">개선 필요</span>
                    </label>
                </div>
            </div>

            <!-- 4. Findability -->
            <div class="form-group">
                <h3>4. 원하는 정보를 찾기 쉬웠나요?</h3>
                <select name="findability" class="styled-select" required>
                    <option value="" disabled selected>선택해주세요</option>
                    <option value="매우 쉬웠다 (직관적)">매우 쉬웠다 (직관적)</option>
                    <option value="쉬웠다 (조금 탐색 필요)">쉬웠다 (조금 탐색 필요)</option>
                    <option value="보통이다">보통이다</option>
                    <option value="어려웠다 (구조 파악 힘듦)">어려웠다 (구조 파악 힘듦)</option>
                    <option value="찾지 못했다">찾지 못했다</option>
                </select>
            </div>

            <!-- 5. Content -->
            <div class="form-group">
                <h3>5. 가장 인상 깊었거나 유용했던 콘텐츠는?</h3>
                <textarea name="useful_content" placeholder="예: 바이브 코딩 튜토리얼, 프로젝트 갤러리 등 구체적으로 적어주세요." rows="4"></textarea>
            </div>

            <!-- 6. Desired Features -->
            <div class="form-group">
                <h3>6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는?</h3>
                <div class="options-grid">
                    <label class="checkbox-card">
                        <input type="checkbox" name="desired_features[]" value="온라인 코딩 에디터/플레이그라운드">
                        <span class="card-content">코딩 에디터</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="desired_features[]" value="강의 일정/신청 시스템">
                        <span class="card-content">강의 신청</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="desired_features[]" value="커뮤니티/댓글 기능">
                        <span class="card-content">커뮤니티</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="desired_features[]" value="작품 다운로드/공유 기능">
                        <span class="card-content">공유 기능</span>
                    </label>
                    <label class="checkbox-card">
                        <input type="checkbox" name="desired_features[]" value="뉴스레터 구독">
                        <span class="card-content">뉴스레터</span>
                    </label>
                    <div class="other-container">
                        <label class="checkbox-card">
                            <input type="checkbox" name="desired_features[]" value="기타">
                            <span class="card-content">기타</span>
                        </label>
                        <input type="text" name="desired_features_other" placeholder="직접 입력" class="other-input">
                    </div>
                </div>
            </div>

            <!-- 7. NPS -->
            <div class="form-group">
                <h3>7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</h3>
                <p class="sub-text">0(절대 아니다) ~ 10(적극 추천)</p>
                <div class="nps-container">
                    <?php for($i=0; $i<=10; $i++): ?>
                        <label class="nps-item">
                            <input type="radio" name="recommendation_score" value="<?= $i ?>" required>
                            <span><?= $i ?></span>
                        </label>
                    <?php endfor; ?>
                </div>
            </div>

            <button type="submit" class="submit-btn">제출하기</button>
        </form>

        <footer>
            <div class="footer-info">
                <p>문의: jvisualschool@gmail.com</p>
                <p>웹사이트: <a href="https://jvibeschool.net/" target="_blank">jvibeschool.net</a></p>
                <p class="copyright">* 이 설문조사는 jvibeschool.com 방문자 경험 개선을 위해 진행됩니다.</p>
            </div>
        </footer>
    </div>
</body>
</html>
