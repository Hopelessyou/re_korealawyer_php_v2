<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 위키',
    'description' => '법률 용어와 절차에 대한 정보를 확인해보세요',
    'page_name' => 'wiki'  // 위키 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<main class="wiki-page">
  <div class="wiki-container">
    <!-- 페이지 헤더 -->
    <div class="wiki-page-header">
      <h1 class="wiki-page-title">법률 위키</h1>
      <p class="wiki-page-description">법률 용어와 절차에 대한 정보를 확인해보세요</p>
            </div>
            
    <!-- 검색 섹션 -->
    <div class="wiki-search-section">
      <div class="wiki-search-container">
        <div class="wiki-search-bar">
          <input type="text" class="wiki-search-input" placeholder="법률 용어나 절차를 검색하세요" aria-label="법률 위키 검색">
          <button class="wiki-search-button" aria-label="검색">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M19 19L13 13M15 8A7 7 0 1 1 1 8A7 7 0 0 1 15 8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
                        </div>
        
        <!-- 빠른 검색 태그 -->
        <div class="wiki-quick-search">
          <span class="wiki-quick-search-label">인기 검색어:</span>
          <div class="wiki-quick-search-tags">
            <button class="wiki-quick-search-tag">소송</button>
            <button class="wiki-quick-search-tag">조정</button>
            <button class="wiki-quick-search-tag">화해</button>
            <button class="wiki-quick-search-tag">손해배상</button>
            <button class="wiki-quick-search-tag">계약</button>
                        </div>
                        </div>
                    </div>
                </div>
                
    <!-- 카테고리 네비게이션 -->
    <div class="wiki-category-nav">
      <button class="wiki-category-nav-item active">전체</button>
      <button class="wiki-category-nav-item">민사법</button>
      <button class="wiki-category-nav-item">형사법</button>
      <button class="wiki-category-nav-item">노동법</button>
      <button class="wiki-category-nav-item">가족법</button>
      <button class="wiki-category-nav-item">부동산법</button>
      <button class="wiki-category-nav-item">상법</button>
    </div>

    <!-- 위키 콘텐츠 -->
    <div class="wiki-content">
      <!-- 법률 용어 섹션 -->
      <section class="wiki-section">
        <div class="wiki-section-header">
          <h2 class="wiki-section-title">법률 용어</h2>
          <p class="wiki-section-description">기본적인 법률 용어와 개념을 이해하세요</p>
        </div>
        
        <div class="wiki-terms-grid">
          <!-- 용어 카드 1 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">소송</h3>
              <span class="wiki-term-category civil">민사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                법원에 법적 분쟁의 해결을 요구하는 절차로, 당사자 간의 권리와 의무를 법적으로 확정하는 제도입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Litigation</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민사소송법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">민사소송</span>
                <span class="wiki-tag">법원</span>
                <span class="wiki-tag">분쟁해결</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 2 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">조정</h3>
              <span class="wiki-term-category civil">민사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                제3자인 조정위원이 중재하여 당사자 간의 분쟁을 합의로 해결하는 절차입니다. 소송보다 빠르고 경제적입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Mediation</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민사조정법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">분쟁조정</span>
                <span class="wiki-tag">합의</span>
                <span class="wiki-tag">조정위원</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 3 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">손해배상</h3>
              <span class="wiki-term-category civil">민사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                불법행위나 계약위반으로 인한 손해를 가해자나 위반자가 피해자에게 금전으로 보상하는 제도입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Damages</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">불법행위</span>
                <span class="wiki-tag">계약위반</span>
                <span class="wiki-tag">보상</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 4 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">고소</h3>
              <span class="wiki-term-category criminal">형사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                범죄 피해자가 수사기관에 범죄사실을 신고하여 범인을 처벌받도록 요구하는 절차입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Criminal Complaint</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">형사소송법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">형사고소</span>
                <span class="wiki-tag">수사기관</span>
                <span class="wiki-tag">처벌</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 5 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">부당해고</h3>
              <span class="wiki-term-category labor">노동법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                정당한 사유 없이 근로자를 해고하는 것으로, 근로기준법상 금지되는 행위입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Unfair Dismissal</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">근로기준법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">해고</span>
                <span class="wiki-tag">근로기준법</span>
                <span class="wiki-tag">구제신청</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 6 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">임대차</h3>
              <span class="wiki-term-category realestate">부동산법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                임대인이 임차인에게 부동산을 사용하게 하고, 임차인이 그 대가로 차임을 지급하는 계약입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Lease</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민법, 주택임대차보호법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">임대</span>
                <span class="wiki-tag">차임</span>
                <span class="wiki-tag">보증금</span>
              </div>
            </div>
          </article>
        </div>
      </section>

      <!-- 법률 절차 섹션 -->
      <section class="wiki-section">
        <div class="wiki-section-header">
          <h2 class="wiki-section-title">법률 절차</h2>
          <p class="wiki-section-description">주요 법률 절차와 진행 과정을 알아보세요</p>
                        </div>
                        
        <div class="wiki-procedures-grid">
          <!-- 절차 카드 1 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">민사소송 절차</h3>
              <span class="wiki-procedure-category civil">민사법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                개인 간의 법적 분쟁을 해결하는 절차로, 소장 제출부터 판결까지의 과정입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">소장 작성 및 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">소송비용 납부</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">변론 및 증거조사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">판결 선고</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">6개월~2년</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소송비용:</span>
                  <span class="wiki-detail-value">소송목적가액의 1.5%</span>
                </div>
              </div>
            </div>
          </article>

          <!-- 절차 카드 2 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">형사고소 절차</h3>
              <span class="wiki-procedure-category criminal">형사법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                범죄 피해자가 범인을 처벌받도록 하는 절차로, 고소장 제출부터 판결까지의 과정입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">고소장 작성 및 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">수사기관 수사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">검찰 송치</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">법원 재판</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">3개월~1년</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">고소비용:</span>
                  <span class="wiki-detail-value">무료</span>
                </div>
              </div>
            </div>
          </article>

          <!-- 절차 카드 3 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">노동위원회 구제신청</h3>
              <span class="wiki-procedure-category labor">노동법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                부당해고나 임금체불 등 노동권 침해에 대한 구제를 신청하는 절차입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">구제신청서 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">노동위원회 심사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">조정 또는 중재</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">구제명령</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">2~4개월</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">신청비용:</span>
                  <span class="wiki-detail-value">무료</span>
                        </div>
                    </div>
                </div>
          </article>
        </div>
      </section>
    </div>

    <!-- 더보기 버튼 -->
    <div class="wiki-load-more">
      <button class="wiki-load-more-btn">더 많은 용어 보기</button>
    </div>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                법원에 법적 분쟁의 해결을 요구하는 절차로, 당사자 간의 권리와 의무를 법적으로 확정하는 제도입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Litigation</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민사소송법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">민사소송</span>
                <span class="wiki-tag">법원</span>
                <span class="wiki-tag">분쟁해결</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 2 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">조정</h3>
              <span class="wiki-term-category civil">민사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                제3자인 조정위원이 중재하여 당사자 간의 분쟁을 합의로 해결하는 절차입니다. 소송보다 빠르고 경제적입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Mediation</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민사조정법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">분쟁조정</span>
                <span class="wiki-tag">합의</span>
                <span class="wiki-tag">조정위원</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 3 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">손해배상</h3>
              <span class="wiki-term-category civil">민사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                불법행위나 계약위반으로 인한 손해를 가해자나 위반자가 피해자에게 금전으로 보상하는 제도입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Damages</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">불법행위</span>
                <span class="wiki-tag">계약위반</span>
                <span class="wiki-tag">보상</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 4 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">고소</h3>
              <span class="wiki-term-category criminal">형사법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                범죄 피해자가 수사기관에 범죄사실을 신고하여 범인을 처벌받도록 요구하는 절차입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Criminal Complaint</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">형사소송법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">형사고소</span>
                <span class="wiki-tag">수사기관</span>
                <span class="wiki-tag">처벌</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 5 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">부당해고</h3>
              <span class="wiki-term-category labor">노동법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                정당한 사유 없이 근로자를 해고하는 것으로, 근로기준법상 금지되는 행위입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Unfair Dismissal</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">근로기준법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">해고</span>
                <span class="wiki-tag">근로기준법</span>
                <span class="wiki-tag">구제신청</span>
              </div>
            </div>
          </article>

          <!-- 용어 카드 6 -->
          <article class="wiki-term-card">
            <div class="wiki-term-card-header">
              <h3 class="wiki-term-title">임대차</h3>
              <span class="wiki-term-category realestate">부동산법</span>
            </div>
            <div class="wiki-term-content">
              <p class="wiki-term-definition">
                임대인이 임차인에게 부동산을 사용하게 하고, 임차인이 그 대가로 차임을 지급하는 계약입니다.
              </p>
              <div class="wiki-term-details">
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">영어:</span>
                  <span class="wiki-detail-value">Lease</span>
                </div>
                <div class="wiki-term-detail">
                  <span class="wiki-detail-label">관련법:</span>
                  <span class="wiki-detail-value">민법, 주택임대차보호법</span>
                </div>
              </div>
              <div class="wiki-term-tags">
                <span class="wiki-tag">임대</span>
                <span class="wiki-tag">차임</span>
                <span class="wiki-tag">보증금</span>
            </div>
        </div>
          </article>
        </div>
      </section>

      <!-- 법률 절차 섹션 -->
      <section class="wiki-section">
        <div class="wiki-section-header">
          <h2 class="wiki-section-title">법률 절차</h2>
          <p class="wiki-section-description">주요 법률 절차와 진행 과정을 알아보세요</p>
        </div>
        
        <div class="wiki-procedures-grid">
          <!-- 절차 카드 1 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">민사소송 절차</h3>
              <span class="wiki-procedure-category civil">민사법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                개인 간의 법적 분쟁을 해결하는 절차로, 소장 제출부터 판결까지의 과정입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">소장 작성 및 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">소송비용 납부</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">변론 및 증거조사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">판결 선고</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">6개월~2년</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소송비용:</span>
                  <span class="wiki-detail-value">소송목적가액의 1.5%</span>
                </div>
              </div>
            </div>
          </article>

          <!-- 절차 카드 2 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">형사고소 절차</h3>
              <span class="wiki-procedure-category criminal">형사법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                범죄 피해자가 범인을 처벌받도록 하는 절차로, 고소장 제출부터 판결까지의 과정입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">고소장 작성 및 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">수사기관 수사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">검찰 송치</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">법원 재판</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">3개월~1년</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">고소비용:</span>
                  <span class="wiki-detail-value">무료</span>
                </div>
              </div>
            </div>
          </article>

          <!-- 절차 카드 3 -->
          <article class="wiki-procedure-card">
            <div class="wiki-procedure-card-header">
              <h3 class="wiki-procedure-title">노동위원회 구제신청</h3>
              <span class="wiki-procedure-category labor">노동법</span>
            </div>
            <div class="wiki-procedure-content">
              <p class="wiki-procedure-description">
                부당해고나 임금체불 등 노동권 침해에 대한 구제를 신청하는 절차입니다.
              </p>
              <div class="wiki-procedure-steps">
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">1</span>
                  <span class="wiki-step-text">구제신청서 제출</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">2</span>
                  <span class="wiki-step-text">노동위원회 심사</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">3</span>
                  <span class="wiki-step-text">조정 또는 중재</span>
                </div>
                <div class="wiki-procedure-step">
                  <span class="wiki-step-number">4</span>
                  <span class="wiki-step-text">구제명령</span>
                </div>
              </div>
              <div class="wiki-procedure-info">
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">소요기간:</span>
                  <span class="wiki-detail-value">2~4개월</span>
                </div>
                <div class="wiki-procedure-detail">
                  <span class="wiki-detail-label">신청비용:</span>
                  <span class="wiki-detail-value">무료</span>
                </div>
              </div>
            </div>
          </article>
        </div>
      </section>
    </div>

    <!-- 더보기 버튼 -->
    <div class="wiki-load-more">
      <button class="wiki-load-more-btn">더 많은 용어 보기</button>
    </div>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
