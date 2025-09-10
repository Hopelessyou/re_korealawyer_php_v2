<?php
/**
 * 데이터베이스 초기화 스크립트
 * 이 파일은 개발 환경에서만 사용하세요.
 */

require_once 'config.php';
require_once 'includes/database.php';

// 개발 환경 확인
if (SITE_URL !== 'http://localhost:8000') {
    die('이 스크립트는 개발 환경에서만 실행할 수 있습니다.');
}

echo "<h1>데이터베이스 초기화</h1>";

try {
    // 데이터베이스 연결 테스트
    $pdo = getDBConnection();
    echo "<p style='color: green;'>✓ 데이터베이스 연결 성공</p>";
    
    // 데이터베이스 초기화
    if (initializeDatabase()) {
        echo "<p style='color: green;'>✓ 데이터베이스 초기화 완료</p>";
        echo "<p>다음 항목들이 생성되었습니다:</p>";
        echo "<ul>";
        echo "<li>사용자 테이블 (users)</li>";
        echo "<li>변호사 프로필 테이블 (lawyer_profiles)</li>";
        echo "<li>법률상담 테이블 (consultations)</li>";
        echo "<li>상담 답변 테이블 (consultation_responses)</li>";
        echo "<li>법률사무소 테이블 (law_firms)</li>";
        echo "<li>법률문서 템플릿 테이블 (document_templates)</li>";
        echo "<li>해결사례 테이블 (case_studies)</li>";
        echo "<li>공지사항 테이블 (notices)</li>";
        echo "</ul>";
        
        echo "<h2>기본 계정 정보</h2>";
        echo "<p><strong>관리자 계정:</strong></p>";
        echo "<ul>";
        echo "<li>이메일: admin@korea-lawyer.com</li>";
        echo "<li>비밀번호: admin123!</li>";
        echo "</ul>";
        
        echo "<p style='color: orange;'>⚠️ 보안을 위해 운영 환경에서는 이 계정의 비밀번호를 변경하세요.</p>";
        
    } else {
        echo "<p style='color: red;'>✗ 데이터베이스 초기화 실패</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>오류: " . $e->getMessage() . "</p>";
    echo "<p>데이터베이스 설정을 확인해주세요:</p>";
    echo "<ul>";
    echo "<li>MySQL/MariaDB 서버가 실행 중인지 확인</li>";
    echo "<li>config.php의 데이터베이스 설정 확인</li>";
    echo "<li>데이터베이스 'korealawyer_db'가 존재하는지 확인</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p><a href='index.php'>홈으로 돌아가기</a></p>";
?>
