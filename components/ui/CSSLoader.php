<?php
/**
 * CSS Loader Component
 * CSS 파일을 자동으로 로드하고 관리하는 컴포넌트
 */

class CSSLoader {
    private $basePath;
    private $cssFiles = [];
    private $loadedFiles = [];
    private $baseUrl;
    
    public function __construct($basePath = null, $baseUrl = null) {
        $this->basePath = $basePath ?: __DIR__ . '/../../css';
        $this->baseUrl = $baseUrl ?: $this->detectBaseUrl();
    }
    
    /**
     * 기본 URL 자동 감지
     */
    private function detectBaseUrl() {
        // 절대 경로 사용 (XAMPP 환경에서 안정적)
        return '/re_korealawyer_php_v2/css/';
    }
    
    /**
     * CSS 파일 추가
     */
    public function add($cssFile, $priority = 0) {
        $this->cssFiles[] = [
            'file' => $cssFile,
            'priority' => $priority
        ];
        return $this;
    }
    
    /**
     * 여러 CSS 파일 한번에 추가
     */
    public function addMultiple($cssFiles, $priority = 0) {
        foreach ($cssFiles as $cssFile) {
            $this->add($cssFile, $priority);
        }
        return $this;
    }
    
    /**
     * 기본 CSS 세트 추가
     */
    public function addBase() {
        $this->add('shared/variables.css', 100);
        $this->add('shared/base.css', 90);
        $this->add('shared/utilities.css', 80);
        return $this;
    }
    
    /**
     * 컴포넌트 CSS 추가
     */
    public function addComponents() {
        $this->add('components/header.css', 70);
        $this->add('components/footer.css', 60);
        return $this;
    }
    
    /**
     * 페이지별 CSS 추가
     */
    public function addPage($pageName) {
        $this->add("pages/{$pageName}.css", 50);
        return $this;
    }
    
    /**
     * CSS 파일 렌더링
     */
    public function render() {
        // 우선순위에 따라 정렬
        usort($this->cssFiles, function($a, $b) {
            return $b['priority'] - $a['priority'];
        });
        
        $output = '';
        foreach ($this->cssFiles as $css) {
            $filePath = $this->basePath . '/' . $css['file'];
            if (file_exists($filePath) && !in_array($css['file'], $this->loadedFiles)) {
                $output .= '<link rel="stylesheet" href="' . $this->baseUrl . htmlspecialchars($css['file']) . '">' . "\n";
                $this->loadedFiles[] = $css['file'];
            }
        }
        
        return $output;
    }
    
    /**
     * CSS 파일 존재 여부 확인
     */
    public function exists($cssFile) {
        $filePath = $this->basePath . '/' . $cssFile;
        return file_exists($filePath);
    }
    
    /**
     * 사용 가능한 CSS 파일 목록 반환
     */
    public function getAvailableFiles() {
        $files = [];
        $directories = ['shared', 'components', 'pages'];
        
        foreach ($directories as $dir) {
            $dirPath = $this->basePath . '/' . $dir;
            if (is_dir($dirPath)) {
                $cssFiles = glob($dirPath . '/*.css');
                foreach ($cssFiles as $file) {
                    $files[] = $dir . '/' . basename($file);
                }
            }
        }
        
        return $files;
    }
    
    /**
     * CSS 파일 목록 초기화
     */
    public function clear() {
        $this->cssFiles = [];
        $this->loadedFiles = [];
        return $this;
    }
    
    /**
     * 미리 정의된 CSS 세트 반환
     */
    public static function getPreset($presetName) {
        $loader = new self();
        
        switch ($presetName) {
            case 'base':
                $loader->addBase();
                break;
            case 'full':
                $loader->addBase()->addComponents();
                break;
            case 'page':
                $loader->addBase()->addComponents();
                break;
            default:
                $loader->addBase();
        }
        
        return $loader;
    }
    
    /**
     * 페이지별 CSS 세트 생성
     */
    public static function forPage($pageName, $includeComponents = true) {
        $loader = new self();
        $loader->addBase();
        
        if ($includeComponents) {
            $loader->addComponents();
        }
        
        $loader->addPage($pageName);
        return $loader;
    }
}
