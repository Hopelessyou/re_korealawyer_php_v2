<?php
/**
 * Component Loader
 * 컴포넌트를 자동으로 로드하고 관리하는 클래스
 */

class ComponentLoader {
    private static $loadedComponents = [];
    private static $basePath;
    
    public static function init($basePath = null) {
        self::$basePath = $basePath ?: __DIR__;
    }
    
    /**
     * 컴포넌트 로드
     */
    public static function load($componentName, $config = []) {
        $componentClass = self::getComponentClass($componentName);
        
        if (!class_exists($componentClass)) {
            self::requireComponent($componentName);
        }
        
        if (!isset(self::$loadedComponents[$componentName])) {
            self::$loadedComponents[$componentName] = new $componentClass($config);
        }
        
        return self::$loadedComponents[$componentName];
    }
    
    /**
     * 컴포넌트 렌더링
     */
    public static function render($componentName, $config = []) {
        $component = self::load($componentName, $config);
        return $component->render();
    }
    
    /**
     * 컴포넌트 클래스명 생성
     */
    private static function getComponentClass($componentName) {
        return ucfirst($componentName);
    }
    
    /**
     * 컴포넌트 파일 require
     */
    private static function requireComponent($componentName) {
        $componentPath = self::getComponentPath($componentName);
        
        if (file_exists($componentPath)) {
            require_once $componentPath;
        } else {
            throw new Exception("Component not found: {$componentName}");
        }
    }
    
    /**
     * 컴포넌트 파일 경로 생성
     */
    private static function getComponentPath($componentName) {
        $basePath = self::$basePath ?: __DIR__;
        
        // layout 컴포넌트인지 확인
        if (in_array($componentName, ['Header', 'Footer', 'Layout'])) {
            return $basePath . "/layout/{$componentName}.php";
        }
        
        // ui 컴포넌트인지 확인
        return $basePath . "/ui/{$componentName}.php";
    }
    
    /**
     * 모든 컴포넌트 초기화
     */
    public static function clearCache() {
        self::$loadedComponents = [];
    }
    
    /**
     * 컴포넌트 존재 여부 확인
     */
    public static function exists($componentName) {
        $componentPath = self::getComponentPath($componentName);
        return file_exists($componentPath);
    }
    
    /**
     * 사용 가능한 컴포넌트 목록 반환
     */
    public static function getAvailableComponents() {
        $components = [];
        $basePath = self::$basePath ?: __DIR__;
        
        // layout 컴포넌트
        $layoutPath = $basePath . '/layout';
        if (is_dir($layoutPath)) {
            $layoutFiles = glob($layoutPath . '/*.php');
            foreach ($layoutFiles as $file) {
                $components[] = 'layout/' . basename($file, '.php');
            }
        }
        
        // ui 컴포넌트
        $uiPath = $basePath . '/ui';
        if (is_dir($uiPath)) {
            $uiFiles = glob($uiPath . '/*.php');
            foreach ($uiFiles as $file) {
                $components[] = 'ui/' . basename($file, '.php');
            }
        }
        
        return $components;
    }
}
