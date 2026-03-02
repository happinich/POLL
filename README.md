# POLL1 - 웹사이트 방문자 피드백 설문 시스템

POLL1은 웹사이트 방문자의 유입 경로, 만족도, 개선 사항 등을 수집하고 시각화된 대시보드를 통해 분석할 수 있는 PHP 기반 설문 조사 도구입니다.

## 🚀 주요 기능

- **방문자 설문**: 직관적인 UI를 통한 피드백 수집 (NPS 점수, 유입 경로, 개선 요청 등)
- **관리자 대시보드**:
    - **실시간 통계**: 누적 응답 수, 평균 NPS, 오늘의 피드백 확인
    - **데이터 시각화**: Chart.js를 사용한 유입 경로, NPS 분포, 일별 트렌드 그래프 제공
    - **피드백 피드**: 최신 응답 상세 내용 실시간 확인
- **보안**: 
    - PDO 기반 Prepared Statements를 사용하여 SQL 인젝션 방어
    - 관리자 페이지 비밀번호 보호
    - 민감한 설정 정보(DB 비밀번호 등)의 Git 추적 제외 관리

## 🛠 기술 스택

- **Backend**: PHP 7.4+ (PDO Extension)
- **Database**: MySQL / MariaDB
- **Frontend**: Vanilla HTML5, CSS3, JavaScript
- **Visualization**: Chart.js v4

## ⚙️ 설치 및 설정 (Developer Setup)

### 1. 요구 사항
- PHP 7.4 이상
- MySQL 5.7 이상
- Web Server (Apache/Nginx)

### 2. 데이터베이스 설정
제공된 SQL 파일을 사용하여 데이터베이스와 테이블을 생성하고 초기 데이터를 구성합니다.

```bash
# 1. 데이터베이스 및 테이블 생성
mysql -u [사용자] -p < setup.sql

# 2. 샘플 데이터 입력 (선택 사항)
mysql -u [사용자] -p POLL1 < sample_data.sql
```

### 3. 환경 파일 설정
보안을 위해 실제 접속 정보는 `db.php`에 저장하며, 이 파일은 Git에 포함되지 않습니다.

1. `db.sample.php` 파일을 복사하여 `db.php`를 생성합니다.
2. `db.php` 파일을 열어 서버 환경에 맞는 DB 접속 정보와 관리자 비밀번호를 수정합니다.

```php
// db.php 수정 예시
$host = 'localhost';
$db   = 'POLL1';
$user = 'your_id';
$pass = 'your_password';

// 관리자 페이지 접속 비밀번호
$admin_pass = 'your_admin_secret';
```

## 📁 파일 구조

- `index.php`: 방문자용 설문 조사 메인 페이지
- `submit.php`: 설문 응답 처리 및 DB 저장 로직
- `admin.php`: 관리자용 통계 분석 대시보드
- `db.php`: 데이터베이스 연결 및 공통 설정 (Git 제외)
- `db.sample.php`: 데이터베이스 설정 템플릿
- `style.css`: 전체 앱 디자인 스타일시트
- `setup.sql`: DB 스키마 생성 스크립트
- `sample_data.sql`: 테스트용 샘플 데이터 스크립트

## 🔒 보안 가이드

- **설정 파일 관리**: `db.php`와 `.pem` 키 파일 등 민감한 정보는 절대 GitHub 공유 레포지토리에 올리지 마세요. (현재 `.gitignore`에 포함됨)
- **비밀번호 관리**: 운영 환경 배포 시 `db.php` 내의 `$admin_pass`를 반드시 강력한 비밀번호로 변경하십시오.
- **배포**: GitHub 배포 전 `AWS.txt` 등 서버 접속 정보가 포함된 파일이 삭제되거나 제외되었는지 확인하십시오.

---
Developed by Antigravity for POLL1 Project.
