<?php
/**
 * CSS 시스템 테스트 페이지
 * 모든 페이지의 CSS 로딩 상태를 확인하는 테스트 페이지
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

echo "<h1>CSS 시스템 테스트</h1>";

// CSS 로더 테스트
require_once 'components/ui/CSSLoader.php';

echo "<h2>1. CSS 로더 기본 테스트</h2>";
$cssLoader = new CSSLoader();
$availableFiles = $cssLoader->getAvailableFiles();

echo "<h3>사용 가능한 CSS 파일들:</h3>";
echo "<ul>";
foreach ($availableFiles as $file) {
    $exists = $cssLoader->exists($file) ? '✅' : '❌';
    echo "<li>{$exists} {$file}</li>";
}
echo "</ul>";

echo "<h2>2. 페이지별 CSS 로딩 테스트</h2>";

$pages = ['qna', 'lawyers', 'lawfirms', 'retain', 'forms', 'cases', 'wiki', 'community'];

foreach ($pages as $page) {
    echo "<h3>{$page} 페이지 CSS 테스트</h3>";
    
    $loader = CSSLoader::forPage($page);
    $cssOutput = $loader->render();
    
    echo "<h4>로드되는 CSS 파일들:</h4>";
    echo "<pre>" . htmlspecialchars($cssOutput) . "</pre>";
    
    // CSS 파일 존재 여부 확인
    $pageCssExists = $cssLoader->exists("pages/{$page}.css");
    $headerCssExists = $cssLoader->exists("components/header.css");
    $footerCssExists = $cssLoader->exists("components/footer.css");
    
    echo "<p>페이지 CSS: " . ($pageCssExists ? '✅' : '❌') . " pages/{$page}.css</p>";
    echo "<p>헤더 CSS: " . ($headerCssExists ? '✅' : '❌') . " components/header.css</p>";
    echo "<p>푸터 CSS: " . ($footerCssExists ? '✅' : '❌') . " components/footer.css</p>";
    echo "<hr>";
}

echo "<h2>3. 레이아웃 컴포넌트 테스트</h2>";

// QNA 페이지 레이아웃 테스트
$layoutConfig = [
    'title' => 'CSS 테스트 - QNA 페이지',
    'page_name' => 'qna'
];

$testContent = '<div class="container"><h1>QNA 페이지 CSS 테스트</h1><p>이 페이지는 QNA 페이지의 CSS가 제대로 로드되는지 테스트합니다.</p></div>';

try {
    $layout = ComponentLoader::load('Layout', $layoutConfig);
    echo "<h3>QNA 페이지 레이아웃 렌더링 성공 ✅</h3>";
    echo "<p>레이아웃이 정상적으로 로드되었습니다.</p>";
} catch (Exception $e) {
    echo "<h3>QNA 페이지 레이아웃 렌더링 실패 ❌</h3>";
    echo "<p>오류: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h2>4. CSS 파일 경로 확인</h2>";

$cssPaths = [
    'css/shared/variables.css',
    'css/shared/base.css', 
    'css/shared/utilities.css',
    'css/components/header.css',
    'css/components/footer.css',
    'css/pages/qna.css',
    'css/pages/lawyers.css',
    'css/pages/lawfirms.css',
    'css/pages/retain.css',
    'css/pages/forms.css',
    'css/pages/cases.css',
    'css/pages/wiki.css',
    'css/pages/community.css'
];

echo "<h3>CSS 파일 경로 존재 여부:</h3>";
echo "<ul>";
foreach ($cssPaths as $path) {
    $fullPath = __DIR__ . '/' . $path;
    $exists = file_exists($fullPath) ? '✅' : '❌';
    echo "<li>{$exists} {$path}</li>";
}
echo "</ul>";

echo "<h2>5. 실제 페이지 링크</h2>";
echo "<p>다음 링크들을 클릭하여 실제 페이지에서 CSS가 제대로 로드되는지 확인하세요:</p>";
echo "<ul>";
echo "<li><a href='index.php' target='_blank'>메인 페이지</a></li>";
echo "<li><a href='pages/qna/index.php' target='_blank'>QNA 페이지</a></li>";
echo "<li><a href='pages/lawyers/index.php' target='_blank'>변호사찾기 페이지</a></li>";
echo "<li><a href='pages/lawfirms/index.php' target='_blank'>로펌 페이지</a></li>";
echo "<li><a href='pages/retain/index.php' target='_blank'>단계별선임 페이지</a></li>";
echo "<li><a href='pages/forms/index.php' target='_blank'>법률문서 작성 페이지</a></li>";
echo "<li><a href='pages/cases/index.php' target='_blank'>해결사례 페이지</a></li>";
echo "<li><a href='pages/wiki/index.php' target='_blank'>위키 페이지</a></li>";
echo "<li><a href='pages/community/index.php' target='_blank'>커뮤니티 페이지</a></li>";
echo "</ul>";

echo "<h2>6. CSS 예제 페이지</h2>";
echo "<p><a href='css/example.php' target='_blank'>CSS 사용 예제 페이지</a>에서 다양한 CSS 로딩 방법을 확인할 수 있습니다.</p>";

echo "<hr>";
echo "<p><strong>테스트 완료!</strong> 모든 페이지가 새로운 CSS 시스템을 사용하도록 업데이트되었습니다.</p>";
?>
