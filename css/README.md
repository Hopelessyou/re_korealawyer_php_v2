# CSS 시스템 구조

이 프로젝트는 체계적인 CSS 관리 시스템을 사용합니다.

## 폴더 구조

```
css/
├── shared/              # 공통 CSS 파일들
│   ├── variables.css    # CSS 변수 (색상, 폰트, 간격 등)
│   ├── base.css         # 기본 스타일 (리셋, 타이포그래피 등)
│   └── utilities.css    # 유틸리티 클래스
├── components/          # 컴포넌트별 CSS
│   ├── header.css       # 헤더 컴포넌트 스타일
│   └── footer.css       # 푸터 컴포넌트 스타일
├── pages/               # 페이지별 CSS
│   ├── qna.css          # 법률상담 페이지
│   ├── lawyers.css      # 변호사찾기 페이지
│   ├── lawfirms.css     # 로펌 페이지
│   ├── retain.css       # 단계별선임 페이지
│   ├── forms.css        # 법률문서 작성 페이지
│   ├── cases.css        # 해결사례 페이지
│   ├── wiki.css         # 위키 페이지
│   └── community.css    # 커뮤니티 페이지
├── example.php          # CSS 사용 예제
└── README.md           # 이 파일
```

## CSS 로딩 우선순위

1. **shared/variables.css** (우선순위: 100) - CSS 변수 정의
2. **shared/base.css** (우선순위: 90) - 기본 스타일
3. **shared/utilities.css** (우선순위: 80) - 유틸리티 클래스
4. **components/header.css** (우선순위: 70) - 헤더 스타일
5. **components/footer.css** (우선순위: 60) - 푸터 스타일
6. **pages/[page].css** (우선순위: 50) - 페이지별 스타일

## 사용 방법

### 1. 레이아웃 컴포넌트에서 자동 로딩

```php
// 기본 CSS 세트 사용
$layoutConfig = [
    'title' => '페이지 제목',
    'css_preset' => 'base'  // variables + base + utilities
];

// 전체 CSS 세트 사용
$layoutConfig = [
    'title' => '페이지 제목',
    'css_preset' => 'full'  // 기본 + 컴포넌트 CSS
];

// 페이지별 CSS 자동 로딩
$layoutConfig = [
    'title' => '페이지 제목',
    'page_name' => 'qna'  // 기본 + 컴포넌트 + QNA 페이지 CSS
];
```

### 2. CSS 로더 직접 사용

```php
require_once 'components/ui/CSSLoader.php';

$cssLoader = new CSSLoader();

// 기본 CSS 추가
$cssLoader->addBase();

// 컴포넌트 CSS 추가
$cssLoader->addComponents();

// 특정 페이지 CSS 추가
$cssLoader->addPage('qna');

// 개별 CSS 파일 추가
$cssLoader->add('custom.css', 40);

// 렌더링
echo $cssLoader->render();
```

### 3. 프리셋 사용

```php
// 기본 프리셋
$loader = CSSLoader::getPreset('base');

// 전체 프리셋
$loader = CSSLoader::getPreset('full');

// 페이지별 프리셋
$loader = CSSLoader::forPage('qna');
```

## CSS 변수 시스템

`shared/variables.css`에서 정의된 CSS 변수들을 사용할 수 있습니다:

### 색상 변수
```css
:root {
    --primary-color: #0066cc;
    --secondary-color: #6c757d;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
    --text-primary: #333333;
    --text-secondary: #666666;
    --bg-primary: #ffffff;
    --bg-secondary: #f8f9fa;
}
```

### 간격 변수
```css
:root {
    --spacing-xs: 0.25rem;
    --spacing-sm: 0.5rem;
    --spacing-md: 1rem;
    --spacing-lg: 1.5rem;
    --spacing-xl: 2rem;
}
```

### 폰트 변수
```css
:root {
    --font-xs: 0.75rem;
    --font-sm: 0.875rem;
    --font-base: 1rem;
    --font-lg: 1.125rem;
    --font-xl: 1.25rem;
}
```

## 유틸리티 클래스

`shared/utilities.css`에서 제공하는 유틸리티 클래스들:

### 레이아웃
```css
.d-flex, .d-block, .d-none
.justify-center, .justify-between
.align-center, .align-start
```

### 간격
```css
.m-1, .m-2, .m-3, .m-4, .m-5
.p-1, .p-2, .p-3, .p-4, .p-5
.mt-1, .mb-1, .ml-1, .mr-1
.pt-1, .pb-1, .pl-1, .pr-1
```

### 텍스트
```css
.text-center, .text-left, .text-right
.text-uppercase, .text-lowercase
.fw-bold, .fw-normal, .fw-light
.fs-lg, .fs-xl, .fs-2xl
```

### 색상
```css
.text-primary, .text-secondary
.bg-primary, .bg-secondary
.text-success, .text-warning, .text-danger
```

## 새로운 CSS 파일 추가

### 1. 페이지별 CSS 추가
```bash
# pages 폴더에 새 CSS 파일 생성
touch css/pages/newpage.css
```

### 2. 컴포넌트 CSS 추가
```bash
# components 폴더에 새 CSS 파일 생성
touch css/components/newcomponent.css
```

### 3. 공통 CSS 추가
```bash
# shared 폴더에 새 CSS 파일 생성
touch css/shared/newshared.css
```

## CSS 작성 가이드라인

1. **CSS 변수 사용**: 하드코딩된 값 대신 CSS 변수 사용
2. **BEM 방법론**: 클래스명은 BEM 방식으로 작성
3. **모바일 우선**: 반응형 디자인은 모바일 우선으로 작성
4. **의미있는 클래스명**: 클래스명은 기능을 명확히 표현
5. **주석 작성**: 복잡한 스타일에는 주석 추가

## 예제 파일

`css/example.php` 파일에서 다양한 CSS 로딩 방법을 확인할 수 있습니다.

## 장점

1. **체계적 관리**: CSS 파일들이 목적별로 분류되어 관리
2. **자동 로딩**: 페이지별로 필요한 CSS만 자동 로딩
3. **우선순위 관리**: CSS 로딩 순서가 자동으로 관리됨
4. **재사용성**: 공통 CSS와 유틸리티 클래스로 코드 중복 최소화
5. **확장성**: 새로운 CSS 파일 쉽게 추가 가능
6. **성능 최적화**: 필요한 CSS만 로딩하여 성능 향상
