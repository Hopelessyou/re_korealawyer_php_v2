<?php
/**
 * 변호사닷컴 - 기본 설정 파일
 * 데이터베이스 연결, 상수 정의, 환경 설정
 */

// 에러 리포팅 설정 (개발 환경)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// 세션 설정
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // HTTPS 사용시 1로 변경
session_start();

// 기본 상수 정의
define('SITE_NAME', '변호사닷컴');
define('SITE_URL', 'http://localhost:8000');
define('SITE_EMAIL', 'info@korea-lawyer.com');
define('SITE_PHONE', '02-537-6902');

// 경로 상수
define('ROOT_PATH', __DIR__);
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');
define('LOGS_PATH', ROOT_PATH . '/logs');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');

// 데이터베이스 설정
define('DB_HOST', 'localhost');
define('DB_NAME', 'korealawyer_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 보안 설정
define('SECRET_KEY', 'your-secret-key-here-change-this-in-production');
define('ENCRYPTION_METHOD', 'AES-256-CBC');

// 파일 업로드 설정
define('MAX_FILE_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx']);

// 페이지네이션 설정
define('ITEMS_PER_PAGE', 20);

// 시간대 설정
date_default_timezone_set('Asia/Seoul');

// 로그 디렉토리 생성
if (!is_dir(LOGS_PATH)) {
    mkdir(LOGS_PATH, 0755, true);
}

// 업로드 디렉토리 생성
if (!is_dir(UPLOADS_PATH)) {
    mkdir(UPLOADS_PATH, 0755, true);
}

// 데이터베이스 연결 함수 (임시로 비활성화)
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            // 데이터베이스 연결 실패시 null 반환 (임시)
            return null;
        }
    }
    
    return $pdo;
}

// 보안 함수들
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// 유틸리티 함수들
function redirect($url) {
    header("Location: " . $url);
    exit();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? 'user'
        ];
    }
    return null;
}

// 자동 로드 함수
spl_autoload_register(function ($class) {
    $file = INCLUDES_PATH . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// 글로벌 변수 설정
$GLOBALS['config'] = [
    'site' => [
        'name' => SITE_NAME,
        'url' => SITE_URL,
        'email' => SITE_EMAIL,
        'phone' => SITE_PHONE
    ],
    'database' => [
        'host' => DB_HOST,
        'name' => DB_NAME,
        'user' => DB_USER,
        'pass' => DB_PASS
    ]
];
?>
