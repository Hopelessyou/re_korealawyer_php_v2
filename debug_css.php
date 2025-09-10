<?php
/**
 * CSS 디버깅 페이지
 * 실제로 어떤 CSS가 로드되는지 확인
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

echo "<h1>CSS 디버깅 페이지</h1>";

// CSS 로더 테스트
require_once 'components/ui/CSSLoader.php';

echo "<h2>1. CSS 로더 직접 테스트</h2>";
$cssLoader = new CSSLoader();
$cssLoader->addBase()->addComponents()->addPage('qna');

echo "<h3>생성된 CSS 링크들:</h3>";
echo "<pre>" . htmlspecialchars($cssLoader->render()) . "</pre>";

echo "<h2>2. 실제 CSS 파일 경로 확인</h2>";
$cssFiles = [
    'css/shared/variables.css',
    'css/shared/base.css',
    'css/shared/utilities.css',
    'css/components/header.css',
    'css/components/footer.css',
    'css/pages/qna.css'
];

foreach ($cssFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    $exists = file_exists($fullPath) ? '✅' : '❌';
    $size = $exists === '✅' ? filesize($fullPath) . ' bytes' : 'N/A';
    echo "<p>{$exists} {$file} ({$size})</p>";
}

echo "<h2>3. 실제 CSS 내용 미리보기</h2>";
foreach ($cssFiles as $file) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "<h3>{$file}</h3>";
        $content = file_get_contents($fullPath);
        $preview = substr($content, 0, 200) . (strlen($content) > 200 ? '...' : '');
        echo "<pre>" . htmlspecialchars($preview) . "</pre>";
    }
}

echo "<h2>4. 레이아웃 컴포넌트 테스트</h2>";
try {
    $layoutConfig = [
        'title' => 'CSS 디버그 테스트',
        'page_name' => 'qna'
    ];
    
    $testContent = '<div class="container"><h1>CSS 테스트</h1><p>이 페이지에서 CSS가 제대로 로드되는지 확인합니다.</p></div>';
    
    $layout = ComponentLoader::load('Layout', $layoutConfig);
    echo "<h3>레이아웃 로드 성공 ✅</h3>";
    
    // 실제 HTML 출력 확인
    echo "<h3>생성된 HTML (head 부분):</h3>";
    ob_start();
    $layout->render($testContent);
    $html = ob_get_clean();
    
    // head 부분만 추출
    if (preg_match('/<head[^>]*>.*?<\/head>/s', $html, $matches)) {
        echo "<pre>" . htmlspecialchars($matches[0]) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<h3>레이아웃 로드 실패 ❌</h3>";
    echo "<p>오류: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h2>5. 브라우저에서 직접 테스트할 링크들</h2>";
echo "<ul>";
echo "<li><a href='http://localhost/re_korealawyer_php_v2/css/shared/variables.css' target='_blank'>variables.css 직접 접근</a></li>";
echo "<li><a href='http://localhost/re_korealawyer_php_v2/css/shared/base.css' target='_blank'>base.css 직접 접근</a></li>";
echo "<li><a href='http://localhost/re_korealawyer_php_v2/css/components/header.css' target='_blank'>header.css 직접 접근</a></li>";
echo "<li><a href='http://localhost/re_korealawyer_php_v2/css/components/footer.css' target='_blank'>footer.css 직접 접근</a></li>";
echo "<li><a href='http://localhost/re_korealawyer_php_v2/css/pages/qna.css' target='_blank'>qna.css 직접 접근</a></li>";
echo "</ul>";

echo "<h2>6. 실제 페이지 링크들</h2>";
echo "<ul>";
echo "<li><a href='index.php' target='_blank'>메인 페이지</a></li>";
echo "<li><a href='pages/qna/index.php' target='_blank'>QNA 페이지</a></li>";
echo "<li><a href='test_css.php' target='_blank'>CSS 테스트 페이지</a></li>";
echo "</ul>";
?>
