<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 법률문서 작성',
    'description' => '필요한 법률문서를 쉽고 빠르게 작성해보세요',
    'page_name' => 'forms'  // 법률문서 작성 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<div class="forms-page">
  <!-- 히어로 섹션 -->
  <div class="forms-hero">
    <div class="forms-hero-badge">
      <span class="forms-badge-text">전문가 감수 법률문서</span>
    </div>
    
    <h1 class="forms-hero-title">어떤 서식을 찾으세요?</h1>
    
    <p class="forms-hero-description">표준 계약서부터 전문가 감수 서식까지, 필요한 법률문서를 쉽고 빠르게 작성하세요.</p>
    
    <!-- 검색 섹션 -->
    <div class="forms-search-container">
      <div class="forms-search-bar">
        <div class="forms-search-input-wrapper">
          <input type="text" class="forms-search-input" placeholder="문서명, 카테고리로 검색하세요" aria-label="문서 검색">
          <button class="forms-search-icon" aria-label="검색">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M19 19L13 13M15 8A7 7 0 1 1 1 8A7 7 0 0 1 15 8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
        <button class="forms-search-button">검색</button>
      </div>
      
      <!-- 빠른 필터 -->
      <div class="forms-quick-filters">
        <button class="forms-quick-filter active">전체</button>
        <button class="forms-quick-filter">무료</button>
        <button class="forms-quick-filter">유료</button>
        <button class="forms-quick-filter">인기</button>
        <button class="forms-quick-filter">최신</button>
      </div>
    </div>
  </div>

  <!-- 인기 문서 카테고리 -->
  <div class="forms-categories-section">
    <h2 class="forms-categories-title">인기 문서 카테고리</h2>
    <div class="forms-categories-grid">
      <div class="forms-category-card">
        <div class="forms-category-icon">📄</div>
        <h3 class="forms-category-title">내용증명</h3>
        <p class="forms-category-description">법적 효력이 있는 공식 문서</p>
        <span class="forms-category-count">24개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">⚖️</div>
        <h3 class="forms-category-title">지급명령</h3>
        <p class="forms-category-description">채권 회수를 위한 신속한 절차</p>
        <span class="forms-category-count">12개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">📋</div>
        <h3 class="forms-category-title">계약서</h3>
        <p class="forms-category-description">다양한 계약 관계 문서</p>
        <span class="forms-category-count">35개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">🤝</div>
        <h3 class="forms-category-title">합의서</h3>
        <p class="forms-category-description">분쟁 해결을 위한 합의 문서</p>
        <span class="forms-category-count">18개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">🚨</div>
        <h3 class="forms-category-title">고소장</h3>
        <p class="forms-category-description">형사 고발 및 고소 문서</p>
        <span class="forms-category-count">15개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">💼</div>
        <h3 class="forms-category-title">근로계약</h3>
        <p class="forms-category-description">고용 관계 관련 문서</p>
        <span class="forms-category-count">22개 서식</span>
      </div>
    </div>
  </div>

  <!-- 문서 필터 섹션 -->
  <div class="forms-filters-section">
    <div class="forms-filters-container">
      <!-- 카테고리 필터 -->
      <div class="forms-category-filters">
        <h3 class="forms-filters-title">카테고리</h3>
        <div class="forms-category-filter-tabs">
          <button class="forms-category-filter-tab active">전체</button>
          <button class="forms-category-filter-tab">노동</button>
          <button class="forms-category-filter-tab">부동산</button>
          <button class="forms-category-filter-tab">가사</button>
          <button class="forms-category-filter-tab">민사</button>
          <button class="forms-category-filter-tab">형사</button>
        </div>
      </div>
      
      <!-- 가격 필터 -->
      <div class="forms-price-filters">
        <h3 class="forms-filters-title">가격</h3>
        <div class="forms-price-filter-tabs">
          <button class="forms-price-filter-tab active">전체</button>
          <button class="forms-price-filter-tab">무료</button>
          <button class="forms-price-filter-tab">유료</button>
        </div>
      </div>
      
      <!-- 정렬 옵션 -->
      <div class="forms-sort-options">
        <h3 class="forms-filters-title">정렬</h3>
        <select class="forms-sort-select">
          <option value="popular">인기순</option>
          <option value="latest">최신순</option>
          <option value="downloads">다운로드순</option>
          <option value="price-low">가격 낮은순</option>
          <option value="price-high">가격 높은순</option>
        </select>
      </div>
    </div>
  </div>

  <!-- 문서 카드 그리드 -->
  <div class="forms-documents-section">
    <h2 class="forms-documents-title">추천 문서</h2>
    <div class="forms-documents-grid">
      <!-- 문서 카드 1 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge labor">노동</div>
          <div class="forms-document-price-badge free">무료</div>
        </div>
        
        <div class="forms-document-card-content">
          <div class="forms-document-icon">📋</div>
          <h3 class="forms-document-title">표준 근로계약서</h3>
          <p class="forms-document-type">계약서</p>
          
          <p class="forms-document-description">
            고용노동부에서 제공하는 표준 근로계약서 서식입니다. 근로 조건, 급여, 근무시간 등의 항목이 포함되어 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">근로계약</span>
            <span class="forms-document-tag">표준서식</span>
            <span class="forms-document-tag">고용</span>
          </div>
          
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">8,540회</span>
            </div>
            <div class="forms-document-updated">2024-03-15</div>
          </div>
        </div>
        
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
      </div>

      <!-- 문서 카드 2 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge labor">노동</div>
          <div class="forms-document-price-badge free">무료</div>
        </div>
        
        <div class="forms-document-card-content">
          <div class="forms-document-icon">📝</div>
          <h3 class="forms-document-title">부당해고 구제신청서</h3>
          <p class="forms-document-type">민원/신고</p>
          
          <p class="forms-document-description">
            노동위원회에 제출하는 부당해고 구제신청 양식입니다. 해고 사유, 경위, 요구사항 등을 작성할 수 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">부당해고</span>
            <span class="forms-document-tag">구제신청</span>
            <span class="forms-document-tag">노동위원회</span>
          </div>
          
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">4,230회</span>
            </div>
            <div class="forms-document-updated">2024-02-20</div>
          </div>
        </div>
        
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
      </div>

      <!-- 문서 카드 3 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge realestate">부동산</div>
          <div class="forms-document-price-badge free">무료</div>
        </div>
        
        <div class="forms-document-card-content">
          <div class="forms-document-icon">🏠</div>
          <h3 class="forms-document-title">임대차계약서 (주택)</h3>
          <p class="forms-document-type">계약서</p>
          
          <p class="forms-document-description">
            주택 임대차 계약에 사용되는 표준 계약서입니다. 보증금, 월세, 계약기간, 특약사항 등을 작성할 수 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">임대차</span>
            <span class="forms-document-tag">전월세</span>
            <span class="forms-document-tag">주택</span>
          </div>
          
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">12,450회</span>
            </div>
            <div class="forms-document-updated">2024-04-01</div>
          </div>
        </div>
        
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
      </div>
    </div>
  </div>

  <!-- 이용 가이드 섹션 -->
  <div class="forms-guide-section">
    <div class="forms-guide-header">
      <h2 class="forms-guide-title">법률문서 이용 가이드</h2>
      <p class="forms-guide-description">전문가가 감수한 법률문서를 쉽고 빠르게 작성하세요</p>
    </div>
    
    <div class="forms-guide-grid">
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">🆓</div>
        <h3 class="forms-guide-card-title">무료 서식 제공</h3>
        <p class="forms-guide-card-description">표준 계약서, 신고서 등 기본적인 법률 서식은 무료로 제공됩니다. 누구나 다운로드하여 활용할 수 있습니다.</p>
      </div>
      
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">⚖️</div>
        <h3 class="forms-guide-card-title">전문가 감수 서식</h3>
        <p class="forms-guide-card-description">변호사가 감수한 고급 서식은 유료로 제공됩니다. 결제 후 문서 작성을 진행하세요.</p>
      </div>
      
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">🤖</div>
        <h3 class="forms-guide-card-title">문서 자동 작성 지원</h3>
        <p class="forms-guide-card-description">Q&A 방식의 단계별 입력을 통해 누구나 쉽고 빠르게 문서를 완성할 수 있습니다.</p>
      </div>
    </div>
  </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

      <div class="forms-category-card">
        <div class="forms-category-icon">📋</div>
        <h3 class="forms-category-title">계약서</h3>
        <p class="forms-category-description">다양한 계약 관계 문서</p>
        <span class="forms-category-count">35개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">🤝</div>
        <h3 class="forms-category-title">합의서</h3>
        <p class="forms-category-description">분쟁 해결을 위한 합의 문서</p>
        <span class="forms-category-count">18개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">🚨</div>
        <h3 class="forms-category-title">고소장</h3>
        <p class="forms-category-description">형사 고발 및 고소 문서</p>
        <span class="forms-category-count">15개 서식</span>
      </div>
      
      <div class="forms-category-card">
        <div class="forms-category-icon">💼</div>
        <h3 class="forms-category-title">근로계약</h3>
        <p class="forms-category-description">고용 관계 관련 문서</p>
        <span class="forms-category-count">22개 서식</span>
      </div>
    </div>
  </div>

  <!-- 문서 필터 섹션 -->
  <div class="forms-filters-section">
    <div class="forms-filters-container">
      <!-- 카테고리 필터 -->
      <div class="forms-category-filters">
        <h3 class="forms-filters-title">카테고리</h3>
        <div class="forms-category-filter-tabs">
          <button class="forms-category-filter-tab active">전체</button>
          <button class="forms-category-filter-tab">노동</button>
          <button class="forms-category-filter-tab">부동산</button>
          <button class="forms-category-filter-tab">가사</button>
          <button class="forms-category-filter-tab">민사</button>
          <button class="forms-category-filter-tab">형사</button>
        </div>
      </div>
      
      <!-- 가격 필터 -->
      <div class="forms-price-filters">
        <h3 class="forms-filters-title">가격</h3>
        <div class="forms-price-filter-tabs">
          <button class="forms-price-filter-tab active">전체</button>
          <button class="forms-price-filter-tab">무료</button>
          <button class="forms-price-filter-tab">유료</button>
        </div>
      </div>
      
      <!-- 정렬 옵션 -->
      <div class="forms-sort-options">
        <h3 class="forms-filters-title">정렬</h3>
        <select class="forms-sort-select">
          <option value="popular">인기순</option>
          <option value="latest">최신순</option>
          <option value="downloads">다운로드순</option>
          <option value="price-low">가격 낮은순</option>
          <option value="price-high">가격 높은순</option>
        </select>
      </div>
    </div>
  </div>

  <!-- 문서 카드 그리드 -->
  <div class="forms-documents-section">
    <h2 class="forms-documents-title">추천 문서</h2>
    <div class="forms-documents-grid">
      <!-- 문서 카드 1 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge labor">노동</div>
          <div class="forms-document-price-badge free">무료</div>
        </div>
        
        <div class="forms-document-card-content">
          <div class="forms-document-icon">📋</div>
          <h3 class="forms-document-title">표준 근로계약서</h3>
          <p class="forms-document-type">계약서</p>
          
          <p class="forms-document-description">
            고용노동부에서 제공하는 표준 근로계약서 서식입니다. 근로 조건, 급여, 근무시간 등의 항목이 포함되어 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">근로계약</span>
            <span class="forms-document-tag">표준서식</span>
            <span class="forms-document-tag">고용</span>
          </div>
          
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">8,540회</span>
            </div>
            <div class="forms-document-updated">2024-03-15</div>
          </div>
        </div>
        
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
      </div>

      <!-- 문서 카드 2 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge labor">노동</div>
          <div class="forms-document-price-badge free">무료</div>
        </div>
        
        <div class="forms-document-card-content">
          <div class="forms-document-icon">📝</div>
          <h3 class="forms-document-title">부당해고 구제신청서</h3>
          <p class="forms-document-type">민원/신고</p>
          
          <p class="forms-document-description">
            노동위원회에 제출하는 부당해고 구제신청 양식입니다. 해고 사유, 경위, 요구사항 등을 작성할 수 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">부당해고</span>
            <span class="forms-document-tag">구제신청</span>
            <span class="forms-document-tag">노동위원회</span>
          </div>
          
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">4,230회</span>
            </div>
            <div class="forms-document-updated">2024-02-20</div>
          </div>
        </div>
        
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
            </div>
            
      <!-- 문서 카드 3 -->
      <div class="forms-document-card">
        <div class="forms-document-card-header">
          <div class="forms-document-category-badge realestate">부동산</div>
          <div class="forms-document-price-badge free">무료</div>
                </div>
                
        <div class="forms-document-card-content">
          <div class="forms-document-icon">🏠</div>
          <h3 class="forms-document-title">임대차계약서 (주택)</h3>
          <p class="forms-document-type">계약서</p>
          
          <p class="forms-document-description">
            주택 임대차 계약에 사용되는 표준 계약서입니다. 보증금, 월세, 계약기간, 특약사항 등을 작성할 수 있습니다.
          </p>
          
          <div class="forms-document-tags">
            <span class="forms-document-tag">임대차</span>
            <span class="forms-document-tag">전월세</span>
            <span class="forms-document-tag">주택</span>
                </div>
                
          <div class="forms-document-stats">
            <div class="forms-document-downloads">
              <span class="forms-download-icon">⬇️</span>
              <span class="forms-download-count">12,450회</span>
            </div>
            <div class="forms-document-updated">2024-04-01</div>
          </div>
                </div>
                
        <div class="forms-document-card-actions">
          <button class="forms-document-primary-btn">문서 작성하기</button>
          <button class="forms-document-secondary-btn">미리보기</button>
        </div>
                </div>
            </div>
        </div>

  <!-- 이용 가이드 섹션 -->
  <div class="forms-guide-section">
    <div class="forms-guide-header">
      <h2 class="forms-guide-title">법률문서 이용 가이드</h2>
      <p class="forms-guide-description">전문가가 감수한 법률문서를 쉽고 빠르게 작성하세요</p>
    </div>
    
    <div class="forms-guide-grid">
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">🆓</div>
        <h3 class="forms-guide-card-title">무료 서식 제공</h3>
        <p class="forms-guide-card-description">표준 계약서, 신고서 등 기본적인 법률 서식은 무료로 제공됩니다. 누구나 다운로드하여 활용할 수 있습니다.</p>
      </div>
      
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">⚖️</div>
        <h3 class="forms-guide-card-title">전문가 감수 서식</h3>
        <p class="forms-guide-card-description">변호사가 감수한 고급 서식은 유료로 제공됩니다. 결제 후 문서 작성을 진행하세요.</p>
      </div>
      
      <div class="forms-guide-card">
        <div class="forms-guide-card-icon">🤖</div>
        <h3 class="forms-guide-card-title">문서 자동 작성 지원</h3>
        <p class="forms-guide-card-description">Q&A 방식의 단계별 입력을 통해 누구나 쉽고 빠르게 문서를 완성할 수 있습니다.</p>
      </div>
    </div>
  </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
