# 📊 POLL - Website Visitor Survey & Insight Dashboard

웹사이트 방문자의 피드백을 수집하고, 실시간 통계 데이터를 시각화하여 제공하는 PHP 기반 설문조사 시스템입니다.

## 🚀 주요 기능

- **Premium Survey UI**: Glassmorphism 디자인이 적용된 현대적인 설문조사 폼.
- **Insight Dashboard**: Chart.js를 활용한 4종의 다이나믹 그래프(유입 경로, 첫인상, 탐색 용이성, NPS).
- **Security First**: 
  - PDO Prepared Statements를 통한 SQL Injection 방지.
  - `htmlspecialchars()`를 통한 XSS 공격 방어.
  - 민감 정보(DB 접속 정보, 관리자 비밀번호)의 설정 파일 분리 및 Git 추적 제외.
- **Responsive Design**: 모바일 및 데스크톱 기기에 최적화된 레이아웃.

## 🛠 기술 스택

- **Backend**: PHP 8.x
- **Database**: MySQL (MariaDB)
- **Frontend**: Vanilla JS, Chart.js, Google Fonts (Outfit, Noto Sans KR)
- **Styling**: Vanilla CSS (Modern CSS properties, Glassmorphism)

## 📂 프로젝트 구조

```text
.
├── admin.php           # 관리자 로그인 및 통계 대시보드
├── index.php           # 방문자용 설문조사 메인 폼
├── submit.php          # 설문 제출 처리 및 결과 안내
├── style.css           # 전체 서비스 공통 스타일 (Glassmorphism)
├── config.php          # (Git 제외) 실제 DB 및 비밀번호 설정
├── config.php.sample   # 배포용 설정 샘플 파일
├── init_db.sql         # 데이터베이스 테이블 생성 스크립트
├── sample_data.sql     # 테스트용 샘플 데이터 (50건)
└── .gitignore          # 보안을 위한 설정 파일 제외 목록
```

## ⚙️ 설치 및 설정 방법 (Self-Hosting)

### 1. 데이터베이스 초기화
MySQL/MariaDB에 접속하여 서버를 구성합니다. 기본 DB 이름은 `POLL`입니다.
```bash
mysql -u root -p < init_db.sql
```
(선택 사항) 샘플 데이터를 입력하려면 다음을 실행하세요.
```bash
mysql -u root -p < sample_data.sql
```

### 2. 설정 파일 생성
보안을 위해 실제 설정 파일은 직접 생성해야 합니다.
```bash
cp config.php.sample config.php
```
이후 `config.php` 파일을 열어 다음 정보를 수정하세요:
- DB 호스트, 이름, 사용자, 비밀번호
- `$admin_passwords` 배열 (관리자 페이지 접근용 비밀번호)

### 3. 웹 서버 설정
PHP 8.x 이상이 설치된 Apache 또는 Nginx 서버의 `DOCUMENT_ROOT`에 파일을 업로드합니다.

## 🔐 보안 메모
본 프로젝트는 GitHub 배포 시 민감 정보 유출을 방지하도록 설계되었습니다.
- `config.php`, `AWS.txt`, `*.pem` 파일 등은 `.gitignore`에 의해 보호됩니다.
- 새로운 비밀번호나 API 키를 추가할 경우 반드시 `config.php` 내에 정의하시기 바랍니다.

## 📄 라이선스
이 프로젝트는 교육 및 개인 용도로 자유롭게 수정 및 배포가 가능합니다.
