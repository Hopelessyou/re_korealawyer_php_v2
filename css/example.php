<?php
/**
 * CSS 시스템 사용 예제
 * 다양한 CSS 로딩 방법을 보여주는 예제 파일
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

echo "<h1>CSS 시스템 사용 예제</h1>";

// 예제 1: 기본 CSS 세트 사용
echo "<h2>예제 1: 기본 CSS 세트</h2>";

$layoutConfig = [
    'title' => 'CSS 예제 - 기본 세트',
    'css_preset' => 'base'
];

$content = '<div class="container"><h1>기본 CSS 세트</h1><p>variables.css, base.css, utilities.css가 로드됩니다.</p></div>';

$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($content);

// 예제 2: 전체 CSS 세트 사용
echo "<h2>예제 2: 전체 CSS 세트</h2>";

$layoutConfig = [
    'title' => 'CSS 예제 - 전체 세트',
    'css_preset' => 'full'
];

$content = '<div class="container"><h1>전체 CSS 세트</h1><p>기본 CSS + 헤더/푸터 CSS가 로드됩니다.</p></div>';

$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($content);

// 예제 3: 페이지별 CSS 사용
echo "<h2>예제 3: 페이지별 CSS</h2>";

$layoutConfig = [
    'title' => 'CSS 예제 - QNA 페이지',
    'page_name' => 'qna'
];

$content = '<div class="container"><h1>QNA 페이지</h1><p>기본 CSS + 컴포넌트 CSS + QNA 페이지 CSS가 로드됩니다.</p></div>';

$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($content);

// 예제 4: CSS 로더 직접 사용
echo "<h2>예제 4: CSS 로더 직접 사용</h2>";

require_once 'components/ui/CSSLoader.php';

$cssLoader = new CSSLoader();
$cssLoader->addBase()
          ->add('components/header.css')
          ->add('pages/lawyers.css');

echo "<h3>로드된 CSS 파일들:</h3>";
echo "<pre>" . htmlspecialchars($cssLoader->render()) . "</pre>";

// 예제 5: 사용 가능한 CSS 파일 목록
echo "<h2>예제 5: 사용 가능한 CSS 파일</h2>";

$availableFiles = $cssLoader->getAvailableFiles();
echo "<h3>사용 가능한 CSS 파일들:</h3>";
echo "<ul>";
foreach ($availableFiles as $file) {
    echo "<li>{$file}</li>";
}
echo "</ul>";

// 예제 6: CSS 파일 존재 여부 확인
echo "<h2>예제 6: CSS 파일 존재 여부 확인</h2>";

$filesToCheck = ['shared/base.css', 'components/header.css', 'pages/qna.css', 'pages/nonexistent.css'];
foreach ($filesToCheck as $file) {
    $exists = $cssLoader->exists($file) ? '존재함' : '존재하지 않음';
    echo "<p>{$file}: {$exists}</p>";
}
?>
