<?php
/**
 * 헤더 CSS 수정 테스트 페이지
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

echo "<h1>헤더 CSS 수정 테스트</h1>";

// CSS 로더 테스트
require_once 'components/ui/CSSLoader.php';

echo "<h2>1. CSS 로더 테스트</h2>";
$cssLoader = new CSSLoader();
$cssLoader->addBase()->addComponents();

echo "<h3>생성된 CSS 링크들:</h3>";
echo "<pre>" . htmlspecialchars($cssLoader->render()) . "</pre>";

echo "<h2>2. 실제 페이지 렌더링 테스트</h2>";

$layoutConfig = [
    'title' => '헤더 CSS 테스트',
    'css_preset' => 'full'
];

$testContent = '
<div class="container">
    <h1>헤더 CSS 수정 테스트</h1>
    <p>이 페이지에서 헤더의 cta-call 버튼이 제대로 표시되는지 확인합니다.</p>
    
    <div style="background: var(--primary, #11b39a); color: white; padding: 20px; margin: 20px 0; border-radius: 6px;">
        <h2>CSS 변수 테스트</h2>
        <p>이 박스는 CSS 변수(--primary)를 사용합니다.</p>
        <p>색상: var(--primary, #11b39a) = #11b39a</p>
    </div>
    
    <div class="test-box" style="border: 2px solid #e5e7eb; padding: 20px; margin: 20px 0; border-radius: 6px;">
        <h3>헤더 스타일 테스트</h3>
        <p>헤더의 cta-call 버튼이 원본과 동일하게 표시되는지 확인하세요.</p>
        <p>특징:</p>
        <ul>
            <li>배경색: #11b39a (브랜드 그린)</li>
            <li>호버 시: #0e947f (진한 그린)</li>
            <li>모양: 둥근 버튼 (border-radius: 999px)</li>
            <li>폰트: 굵게 (font-weight: 800)</li>
        </ul>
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

echo "<h2>3. CSS 파일 직접 접근 테스트</h2>";
echo "<p>다음 링크들을 클릭하여 CSS 파일이 직접 로드되는지 확인하세요:</p>";
echo "<ul>";
echo "<li><a href='/re_korealawyer_php_v2/css/shared/variables.css' target='_blank'>variables.css</a></li>";
echo "<li><a href='/re_korealawyer_php_v2/css/components/header.css' target='_blank'>header.css</a></li>";
echo "</ul>";

echo "<h2>4. 실제 페이지 링크들</h2>";
echo "<ul>";
echo "<li><a href='index.php' target='_blank'>메인 페이지</a></li>";
echo "<li><a href='pages/qna/index.php' target='_blank'>QNA 페이지</a></li>";
echo "<li><a href='test_css_fix.php' target='_blank'>CSS 수정 테스트 페이지</a></li>";
echo "</ul>";

echo "<h2>5. 확인사항</h2>";
echo "<ul>";
echo "<li>헤더의 전화번호 버튼(cta-call)이 녹색(#11b39a)으로 표시되는지 확인</li>";
echo "<li>마우스 호버 시 진한 녹색(#0e947f)으로 변경되는지 확인</li>";
echo "<li>버튼 모양이 둥근 형태인지 확인</li>";
echo "<li>전화번호 텍스트가 굵게 표시되는지 확인</li>";
echo "</ul>";
?>
