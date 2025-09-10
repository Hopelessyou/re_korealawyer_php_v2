<?php
// 간단한 테스트 페이지
echo "PHP가 정상적으로 작동합니다!<br>";
echo "현재 시간: " . date('Y-m-d H:i:s') . "<br>";
echo "PHP 버전: " . phpversion() . "<br>";

// 파일 존재 확인
$files = ['config.php', 'includes/functions.php', 'header.php', 'footer.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✓ {$file} 존재<br>";
    } else {
        echo "✗ {$file} 없음<br>";
    }
}

// CSS 파일 확인
$cssFiles = ['css/header.css', 'css/footer.css'];
foreach ($cssFiles as $file) {
    if (file_exists($file)) {
        echo "✓ {$file} 존재<br>";
    } else {
        echo "✗ {$file} 없음<br>";
    }
}
?>
