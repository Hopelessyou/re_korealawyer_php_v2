<?php
/**
 * Layout Component
 * 전체 페이지 레이아웃을 관리하는 컴포넌트
 */

require_once __DIR__ . '/Header.php';
require_once __DIR__ . '/Footer.php';
require_once __DIR__ . '/../ui/CSSLoader.php';

class Layout {
    private $header;
    private $footer;
    private $cssLoader;
    private $config;
    
    public function __construct($config = []) {
        $this->config = array_merge([
            'title' => '변호사닷컴',
            'description' => '쉽고 빠른 무료법률상담',
            'keywords' => '법률상담, 변호사, 로펌, 법률서비스',
            'css_files' => [],
            'js_files' => [],
            'show_header' => true,
            'show_footer' => true,
            'header_config' => [],
            'footer_config' => [],
            'page_name' => null,
            'css_preset' => 'full'
        ], $config);
        
        $this->header = new Header($this->config['header_config']);
        $this->footer = new Footer($this->config['footer_config']);
        $this->cssLoader = $this->initializeCSSLoader();
    }
    
    public function render($content = '') {
        ob_start();
        ?>
        <!DOCTYPE html>
        <html lang="ko">
        <head>
            <?php $this->renderHead(); ?>
        </head>
        <body>
            <?php if ($this->config['show_header']): ?>
                <?php echo $this->header->render(); ?>
            <?php endif; ?>
            
            <main class="main-content">
                <?php echo $content; ?>
            </main>
            
            <?php if ($this->config['show_footer']): ?>
                <?php echo $this->footer->render(); ?>
            <?php endif; ?>
            
            <?php $this->renderScripts(); ?>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    private function renderHead() {
        ?>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($this->config['title']); ?></title>
        <meta name="description" content="<?php echo htmlspecialchars($this->config['description']); ?>">
        <meta name="keywords" content="<?php echo htmlspecialchars($this->config['keywords']); ?>">
        
        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        
        <!-- CSS Files -->
        <?php echo $this->cssLoader->render(); ?>
        <?php foreach ($this->config['css_files'] as $css): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars($css); ?>">
        <?php endforeach; ?>
        <?php
    }
    
    private function renderScripts() {
        foreach ($this->config['js_files'] as $js): ?>
            <script src="<?php echo htmlspecialchars($js); ?>"></script>
        <?php endforeach;
    }
    
    // 헤더만 렌더링하는 메서드
    public function renderHeader() {
        return $this->header->render();
    }
    
    // 푸터만 렌더링하는 메서드
    public function renderFooter() {
        return $this->footer->render();
    }
    
    // 설정 업데이트 메서드
    public function updateConfig($newConfig) {
        $this->config = array_merge($this->config, $newConfig);
        
        if (isset($newConfig['header_config'])) {
            $this->header = new Header($newConfig['header_config']);
        }
        
        if (isset($newConfig['footer_config'])) {
            $this->footer = new Footer($newConfig['footer_config']);
        }
        
        if (isset($newConfig['page_name']) || isset($newConfig['css_preset'])) {
            $this->cssLoader = $this->initializeCSSLoader();
        }
    }
    
    /**
     * CSS 로더 초기화
     */
    private function initializeCSSLoader() {
        $loader = new CSSLoader();
        
        // 페이지별 CSS 설정
        if ($this->config['page_name']) {
            $loader = CSSLoader::forPage($this->config['page_name']);
        } else {
            // 프리셋 사용
            $loader = CSSLoader::getPreset($this->config['css_preset']);
        }
        
        return $loader;
    }
}
