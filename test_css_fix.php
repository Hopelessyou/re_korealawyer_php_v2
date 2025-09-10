<?php
/**
 * CSS 수정 후 테스트 페이지
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

echo "<h1>CSS 수정 후 테스트</h1>";

// CSS 로더 테스트
require_once 'components/ui/CSSLoader.php';

echo "<h2>1. CSS 로더 경로 테스트</h2>";
$cssLoader = new CSSLoader();
$cssLoader->addBase()->addComponents()->addPage('qna');

echo "<h3>생성된 CSS 링크들:</h3>";
echo "<pre>" . htmlspecialchars($cssLoader->render()) . "</pre>";

echo "<h2>2. 실제 페이지 렌더링 테스트</h2>";

$layoutConfig = [
    'title' => 'CSS 수정 테스트',
    'page_name' => 'qna'
];

$testContent = '
<div class="container">
    <h1>CSS 적용 테스트</h1>
    <p>이 페이지에서 CSS가 제대로 적용되는지 확인합니다.</p>
    
    <div style="background: var(--primary-color, #0066cc); color: white; padding: 20px; margin: 20px 0; border-radius: 6px;">
        <h2>CSS 변수 테스트</h2>
        <p>이 박스는 CSS 변수(--primary-color)를 사용합니다.</p>
    </div>
    
    <div class="test-box" style="border: 2px solid #e5e7eb; padding: 20px; margin: 20px 0; border-radius: 6px;">
        <h3>헤더/푸터 스타일 테스트</h3>
        <p>헤더와 푸터의 스타일이 제대로 적용되었는지 확인하세요.</p>
    </div>
</div>';

try {
    $layout = ComponentLoader::load('Layout', $layoutConfig);
    echo "<h3>레이아웃 로드 성공 ✅</h3>";
    
    // 실제 HTML 출력
    echo "<h3>렌더링된 페이지:</h3>";
    echo $layout->render($testContent);
    
} catch (Exception $e) {
    echo "<h3>레이아웃 로드 실패 ❌</h3>";
    echo "<p>오류: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h2>3. 브라우저 개발자 도구 확인사항</h2>";
echo "<ul>";
echo "<li>F12를 눌러 개발자 도구를 열어주세요</li>";
echo "<li>Network 탭에서 CSS 파일들이 200 상태로 로드되는지 확인</li>";
echo "<li>Elements 탭에서 head 부분에 CSS 링크가 제대로 있는지 확인</li>";
echo "<li>Console 탭에서 CSS 관련 오류가 없는지 확인</li>";
echo "</ul>";

echo "<h2>4. 직접 CSS 파일 접근 테스트</h2>";
echo "<p>다음 링크들을 클릭하여 CSS 파일이 직접 로드되는지 확인하세요:</p>";
echo "<ul>";
echo "<li><a href='/re_korealawyer_php_v2/css/shared/variables.css' target='_blank'>variables.css</a></li>";
echo "<li><a href='/re_korealawyer_php_v2/css/shared/base.css' target='_blank'>base.css</a></li>";
echo "<li><a href='/re_korealawyer_php_v2/css/components/header.css' target='_blank'>header.css</a></li>";
echo "<li><a href='/re_korealawyer_php_v2/css/components/footer.css' target='_blank'>footer.css</a></li>";
echo "<li><a href='/re_korealawyer_php_v2/css/pages/qna.css' target='_blank'>qna.css</a></li>";
echo "</ul>";

echo "<h2>5. 실제 페이지 링크</h2>";
echo "<ul>";
echo "<li><a href='index.php' target='_blank'>메인 페이지</a></li>";
echo "<li><a href='pages/qna/index.php' target='_blank'>QNA 페이지</a></li>";
echo "<li><a href='pages/lawyers/index.php' target='_blank'>변호사찾기 페이지</a></li>";
echo "</ul>";
?>
