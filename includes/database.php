<?php
/**
 * 데이터베이스 스키마 및 초기 데이터
 */

// 데이터베이스 테이블 생성 SQL
function getCreateTablesSQL() {
    return [
        // 사용자 테이블
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            name VARCHAR(100) NOT NULL,
            phone VARCHAR(20),
            role ENUM('user', 'lawyer', 'admin') DEFAULT 'user',
            status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_email (email),
            INDEX idx_role (role),
            INDEX idx_status (status)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 변호사 프로필 테이블
        "CREATE TABLE IF NOT EXISTS lawyer_profiles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            license_number VARCHAR(50) UNIQUE,
            law_firm VARCHAR(255),
            specialization TEXT,
            experience_years INT DEFAULT 0,
            education TEXT,
            certifications TEXT,
            languages TEXT,
            consultation_fee INT DEFAULT 0,
            bio TEXT,
            profile_image VARCHAR(255),
            is_verified BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_license (license_number),
            INDEX idx_verified (is_verified)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 법률상담 테이블
        "CREATE TABLE IF NOT EXISTS consultations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            lawyer_id INT,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            category VARCHAR(100),
            status ENUM('pending', 'assigned', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
            priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
            consultation_fee INT DEFAULT 0,
            response_deadline DATETIME,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_user_id (user_id),
            INDEX idx_lawyer_id (lawyer_id),
            INDEX idx_status (status),
            INDEX idx_category (category),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 상담 답변 테이블
        "CREATE TABLE IF NOT EXISTS consultation_responses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            consultation_id INT NOT NULL,
            lawyer_id INT NOT NULL,
            content TEXT NOT NULL,
            is_public BOOLEAN DEFAULT TRUE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (consultation_id) REFERENCES consultations(id) ON DELETE CASCADE,
            FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_consultation_id (consultation_id),
            INDEX idx_lawyer_id (lawyer_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 법률사무소 테이블
        "CREATE TABLE IF NOT EXISTS law_firms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            address TEXT,
            phone VARCHAR(20),
            email VARCHAR(255),
            website VARCHAR(255),
            established_year INT,
            employee_count INT,
            specialties TEXT,
            logo VARCHAR(255),
            is_verified BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_name (name),
            INDEX idx_verified (is_verified)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 법률문서 템플릿 테이블
        "CREATE TABLE IF NOT EXISTS document_templates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            category VARCHAR(100),
            content TEXT NOT NULL,
            variables JSON,
            is_free BOOLEAN DEFAULT TRUE,
            price INT DEFAULT 0,
            download_count INT DEFAULT 0,
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_category (category),
            INDEX idx_is_free (is_free),
            INDEX idx_created_by (created_by)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 해결사례 테이블
        "CREATE TABLE IF NOT EXISTS case_studies (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            category VARCHAR(100),
            case_type VARCHAR(100),
            outcome TEXT,
            lawyer_id INT,
            is_public BOOLEAN DEFAULT TRUE,
            view_count INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (lawyer_id) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_category (category),
            INDEX idx_case_type (case_type),
            INDEX idx_lawyer_id (lawyer_id),
            INDEX idx_is_public (is_public)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",

        // 공지사항 테이블
        "CREATE TABLE IF NOT EXISTS notices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            content TEXT NOT NULL,
            type ENUM('notice', 'update', 'maintenance') DEFAULT 'notice',
            is_important BOOLEAN DEFAULT FALSE,
            view_count INT DEFAULT 0,
            created_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
            INDEX idx_type (type),
            INDEX idx_is_important (is_important),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
    ];
}

// 초기 데이터 삽입
function getInitialDataSQL() {
    return [
        // 관리자 계정 생성
        "INSERT IGNORE INTO users (email, password, name, role, status) VALUES 
        ('admin@korea-lawyer.com', '" . password_hash('admin123!', PASSWORD_DEFAULT) . "', '관리자', 'admin', 'active')",

        // 기본 공지사항
        "INSERT IGNORE INTO notices (title, content, type, is_important, created_by) VALUES 
        ('[안내] 개인정보처리방침 개정(25년 5월 20일 적용) 사전 안내', '개인정보처리방침이 2025년 5월 20일부터 개정 적용됩니다.', 'notice', TRUE, 1),
        ('[안내] 2025년 5월 고객센터 휴무일 안내', '2025년 5월 고객센터 휴무일을 안내드립니다.', 'notice', FALSE, 1),
        ('[안내] 개인정보처리방침 개정(25년 4월 29일 적용) 사전 안내', '개인정보처리방침이 2025년 4월 29일부터 개정 적용됩니다.', 'notice', FALSE, 1)",

        // 기본 법률문서 템플릿
        "INSERT IGNORE INTO document_templates (title, description, category, content, is_free, created_by) VALUES 
        ('계약서 템플릿', '기본 계약서 양식', '계약서', '계약서 내용 템플릿...', TRUE, 1),
        ('소장서 템플릿', '민사소송 소장서 양식', '소송서류', '소장서 내용 템플릿...', TRUE, 1)"
    ];
}

// 데이터베이스 초기화 함수
function initializeDatabase() {
    try {
        $pdo = getDBConnection();
        
        // 테이블 생성
        $createTables = getCreateTablesSQL();
        foreach ($createTables as $sql) {
            $pdo->exec($sql);
        }
        
        // 초기 데이터 삽입
        $initialData = getInitialDataSQL();
        foreach ($initialData as $sql) {
            $pdo->exec($sql);
        }
        
        logMessage("Database initialized successfully");
        return true;
        
    } catch (PDOException $e) {
        error_log("Database initialization failed: " . $e->getMessage());
        return false;
    }
}

// 데이터베이스 백업 함수
function backupDatabase($backupPath = null) {
    if ($backupPath === null) {
        $backupPath = ROOT_PATH . '/backups/db_backup_' . date('Y-m-d_H-i-s') . '.sql';
    }
    
    $backupDir = dirname($backupPath);
    if (!is_dir($backupDir)) {
        mkdir($backupDir, 0755, true);
    }
    
    $command = sprintf(
        'mysqldump --host=%s --user=%s --password=%s %s > %s',
        escapeshellarg(DB_HOST),
        escapeshellarg(DB_USER),
        escapeshellarg(DB_PASS),
        escapeshellarg(DB_NAME),
        escapeshellarg($backupPath)
    );
    
    exec($command, $output, $returnCode);
    
    if ($returnCode === 0) {
        logMessage("Database backup created: " . $backupPath);
        return $backupPath;
    } else {
        error_log("Database backup failed");
        return false;
    }
}
?>
