# 컴포넌트 시스템

이 프로젝트는 재사용 가능한 PHP 컴포넌트 시스템을 사용합니다.

## 폴더 구조

```
components/
├── layout/           # 레이아웃 컴포넌트
│   ├── Header.php    # 헤더 컴포넌트
│   ├── Footer.php    # 푸터 컴포넌트
│   └── Layout.php    # 전체 레이아웃 컴포넌트
├── ui/               # UI 컴포넌트 (향후 확장)
├── ComponentLoader.php # 컴포넌트 로더
├── example.php       # 사용 예제
└── README.md         # 이 파일
```

## 사용 방법

### 1. 기본 설정

```php
<?php
require_once 'components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/components');
?>
```

### 2. 레이아웃 컴포넌트 사용

```php
// 레이아웃 설정
$layoutConfig = [
    'title' => '페이지 제목',
    'description' => '페이지 설명',
    'css_files' => ['css/header.css', 'css/footer.css']
];

// 메인 콘텐츠
$content = '<div class="container"><h1>내용</h1></div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($content);
```

### 3. 개별 컴포넌트 사용

```php
// 헤더만 사용
$header = ComponentLoader::load('Header', ['show_search' => false]);
echo $header->render();

// 푸터만 사용
$footer = ComponentLoader::load('Footer', ['company_name' => '커스텀 회사명']);
echo $footer->render();

// 직접 렌더링
echo ComponentLoader::render('Header', ['show_phone' => false]);
```

## 컴포넌트 설정 옵션

### Header 컴포넌트

```php
$headerConfig = [
    'show_search' => true,        // 검색 버튼 표시 여부
    'show_user_menu' => true,     // 사용자 메뉴 표시 여부
    'show_phone' => true,         // 전화 버튼 표시 여부
    'phone_number' => '02-537-6902', // 전화번호
    'brand_text' => '변호사닷컴.', // 브랜드 텍스트
    'tagline' => '쉽고 빠른 무료법률상담' // 태그라인
];
```

### Footer 컴포넌트

```php
$footerConfig = [
    'company_name' => '변호사닷컴.',
    'tagline' => '쉽고 빠른 무료법률상담',
    'company_info' => [
        'address' => '서울특별시 서초구 서초대로 270 서브빌딩 4층',
        'business_number' => '108-20-25341',
        'ceo' => '유철현',
        'phone' => '02) 537-6947',
        'fax' => '02) 6442-6246',
        'email' => 'info@korea-lawyer.com'
    ],
    'footer_links' => [
        'company' => '회사소개',
        'terms' => '이용약관',
        // ... 기타 링크
    ],
    'social_links' => [
        'blog' => ['url' => '#', 'label' => '블로그'],
        // ... 기타 소셜 링크
    ],
    'notices' => [
        ['title' => '공지사항 제목', 'date' => '2025-01-01'],
        // ... 기타 공지사항
    ]
];
```

### Layout 컴포넌트

```php
$layoutConfig = [
    'title' => '페이지 제목',
    'description' => '페이지 설명',
    'keywords' => '키워드1, 키워드2',
    'css_files' => ['css/style1.css', 'css/style2.css'],
    'js_files' => ['js/script1.js', 'js/script2.js'],
    'show_header' => true,
    'show_footer' => true,
    'header_config' => [], // 헤더 설정
    'footer_config' => []  // 푸터 설정
];
```

## 유틸리티 메서드

### 컴포넌트 존재 여부 확인

```php
if (ComponentLoader::exists('Header')) {
    echo "Header 컴포넌트가 존재합니다.";
}
```

### 사용 가능한 컴포넌트 목록

```php
$components = ComponentLoader::getAvailableComponents();
foreach ($components as $component) {
    echo $component . "\n";
}
```

### 컴포넌트 캐시 초기화

```php
ComponentLoader::clearCache();
```

## 장점

1. **재사용성**: 컴포넌트를 여러 페이지에서 재사용 가능
2. **유지보수성**: 컴포넌트별로 독립적인 관리
3. **확장성**: 새로운 컴포넌트 쉽게 추가 가능
4. **설정 가능**: 각 컴포넌트의 동작을 설정으로 제어
5. **캐싱**: 컴포넌트 인스턴스 캐싱으로 성능 최적화

## 예제 파일

`example.php` 파일에서 다양한 사용 예제를 확인할 수 있습니다.

## 향후 계획

- UI 컴포넌트 추가 (버튼, 폼, 카드 등)
- 컴포넌트 테마 시스템
- 컴포넌트 데이터 바인딩
- 컴포넌트 이벤트 시스템
