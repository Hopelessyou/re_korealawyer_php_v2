<?php
/**
 * 컴포넌트 사용 예제
 * 다양한 컴포넌트 사용 방법을 보여주는 예제 파일
 */

require_once 'config.php';
require_once 'includes/functions.php';
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');

// 예제 1: 기본 레이아웃 사용
echo "<h2>예제 1: 기본 레이아웃</h2>";

$layoutConfig = [
    'title' => '컴포넌트 예제 - 기본 레이아웃',
    'description' => '기본 레이아웃 컴포넌트 사용 예제',
    'css_files' => ['css/header.css', 'css/footer.css']
];

$content = '<div class="container"><h1>기본 레이아웃 예제</h1><p>이것은 기본 레이아웃을 사용한 예제입니다.</p></div>';

$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($content);

// 예제 2: 헤더만 사용
echo "<h2>예제 2: 헤더만 사용</h2>";

$headerConfig = [
    'show_search' => false,
    'show_phone' => false
];

$header = ComponentLoader::load('Header', $headerConfig);
echo $header->render();

// 예제 3: 푸터만 사용
echo "<h2>예제 3: 푸터만 사용</h2>";

$footerConfig = [
    'company_name' => '커스텀 회사명',
    'tagline' => '커스텀 태그라인'
];

$footer = ComponentLoader::load('Footer', $footerConfig);
echo $footer->render();

// 예제 4: 컴포넌트 직접 렌더링
echo "<h2>예제 4: 직접 렌더링</h2>";

echo ComponentLoader::render('Header', ['show_search' => true]);

// 예제 5: 사용 가능한 컴포넌트 목록
echo "<h2>예제 5: 사용 가능한 컴포넌트</h2>";

$availableComponents = ComponentLoader::getAvailableComponents();
echo "<ul>";
foreach ($availableComponents as $component) {
    echo "<li>{$component}</li>";
}
echo "</ul>";

// 예제 6: 컴포넌트 존재 여부 확인
echo "<h2>예제 6: 컴포넌트 존재 여부 확인</h2>";

$componentsToCheck = ['Header', 'Footer', 'Layout', 'NonExistent'];
foreach ($componentsToCheck as $component) {
    $exists = ComponentLoader::exists($component) ? '존재함' : '존재하지 않음';
    echo "<p>{$component}: {$exists}</p>";
}
?>
