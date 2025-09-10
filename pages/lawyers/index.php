<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 변호사찾기',
    'description' => '전문 분야별로 검증된 변호사를 찾아보세요',
    'page_name' => 'lawyers'  // 변호사찾기 페이지 CSS 자동 로드
];
// 메인 콘텐츠
$mainContent = '
<main class="lawyers-page" aria-label="변호사 찾기">
  <!-- 메인 레이아웃 -->
  <div class="lawyers-layout">
    <div class="lawyers-main">
      
      <!-- 분야별 찾기 섹션 -->
      <section class="lawyers-categories-section">
        <div class="lawyers-section-header">
          <h2 class="lawyers-section-title">분야별 변호사 찾기</h2>
          <p class="lawyers-section-description">전문 분야를 선택하여 해당 분야의 전문 변호사를 찾아보세요</p>
        </div>
        
        <div class="lawyers-categories-grid">
          <!-- 좌측 네비게이션 -->
          <nav class="lawyers-category-nav">
            <ul class="lawyers-category-nav-list">
              <li><button type="button" class="lawyers-category-nav-item active" data-category="sexual">성범죄</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="property">재산범죄</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="traffic">교통사고/범죄</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="criminal-procedure">형사절차</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="assault">폭행/협박</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="defamation">명예훼손/모욕</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="other-criminal">기타 형사범죄</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="real-estate">부동산/임대차</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="money-contract">금전/계약 문제</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="civil-procedure">민사절차</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="other-civil">기타 민사문제</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="family">가족</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="company">회사</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="medical-tax">의료/세금/행정</button></li>
              <li><button type="button" class="lawyers-category-nav-item" data-category="it-ip-finance">IT/지식재산/금융</button></li>
            </ul>
          </nav>

          <!-- 우측 카테고리 내용 -->
          <div class="lawyers-category-content">
            <!-- 성범죄 -->
            <div class="lawyers-category-section active" data-category="sexual">
              <div class="lawyers-category-header">
                <h3 class="lawyers-category-title">성범죄</h3>
              </div>
              <div class="lawyers-category-items-grid">
                <a href="#" class="lawyers-category-item">
                  <div class="lawyers-category-item-icon">⚖️</div>
                  <div class="lawyers-category-item-content">
                    <h4 class="lawyers-category-item-title">성매매</h4>
                    <p class="lawyers-category-item-desc">조건만남, 랜덤채팅, 유흥업소, 유사성매매 등</p>
                  </div>
                </a>
                <a href="#" class="lawyers-category-item">
                  <div class="lawyers-category-item-icon">🛡️</div>
                  <div class="lawyers-category-item-content">
                    <h4 class="lawyers-category-item-title">성폭력/강제추행 등</h4>
                    <p class="lawyers-category-item-desc">성폭행, 준강간, 데이트폭력, 성희롱, 성추행 등</p>
                  </div>
                </a>
                <div class="lawyers-category-item">
                  <div class="lawyers-category-item-icon">👶</div>
                  <div class="lawyers-category-item-content">
                    <h4 class="lawyers-category-item-title">미성년 대상 성범죄</h4>
                    <p class="lawyers-category-item-desc">아동청소년보호법, 미성년성매매 등</p>
                  </div>
                </div>
                <div class="lawyers-category-item">
                  <div class="lawyers-category-item-icon">💻</div>
                  <div class="lawyers-category-item-content">
                    <h4 class="lawyers-category-item-title">디지털 성범죄</h4>
                    <p class="lawyers-category-item-desc">통신매체이용음란죄, 웹하드, 몰카, 음란물유포 등</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- 변호사 리스트 섹션 -->
      <section class="lawyers-list-section">
        <div class="lawyers-section-header">
          <h2 class="lawyers-section-title">추천 변호사</h2>
          <p class="lawyers-section-description">전문 분야별 추천 변호사를 만나보세요</p>
        </div>
        
        <div class="lawyers-ll-items">
          <!-- 변호사 1 -->
          <div class="lawyers-ll-item">
            <div class="lawyers-ad-badge">
              <div class="lawyers-ad-badge-content">
                <span>AD LAWYERS 광고</span>
              </div>
            </div>
            
            <div class="lawyers-lawyer-card-content">
              <div class="lawyers-lawyer-info-section">
                <!-- 배지 -->
                <div class="lawyers-lawyer-badges">
                  <div class="lawyers-badge-item">
                    <div class="lawyers-badge-icon">⭐</div>
                    <span>해결사</span>
                  </div>
                  <div class="lawyers-badge-item">
                    <div class="lawyers-badge-icon">⭐</div>
                    <span>예약준수</span>
                  </div>
                </div>
                
                <!-- 변호사 이름과 법무법인 -->
                <div class="lawyers-lawyer-name-section">
                  <h3 class="lawyers-lawyer-name">김정환 변호사</h3>
                  <span class="lawyers-lawyer-firm-info">JY법률사무소 · 관련분야 후기 2개</span>
                </div>
                
                <!-- 전문 분야 -->
                <div class="lawyers-lawyer-specialty">
                  &lt;성매매 전문&gt; 장부단속/성매매협박/성매매처벌 해결책
                </div>
                
                <!-- 해시태그 -->
                <div class="lawyers-lawyer-hashtags">
                  <span class="lawyers-hashtag">#성매매알선</span>
                  <span class="lawyers-hashtag">#장부단속</span>
                </div>
                
                <!-- 연락처 아이콘 -->
                <div class="lawyers-lawyer-contact-icons">
                  <div class="lawyers-contact-icon">📞</div>
                  <div class="lawyers-contact-icon">📧</div>
                  <div class="lawyers-contact-icon">💬</div>
                </div>
              </div>
              
              <!-- 변호사 프로필 이미지 -->
              <div class="lawyers-lawyer-profile-image">
                <img src="https://placehold.co/128x128" alt="김정환 변호사">
              </div>
            </div>
            
            <!-- 간편 문의 라벨 -->
            <div class="lawyers-quick-inquiry-label">간편 문의</div>
            
            <!-- 서비스 옵션 -->
            <div class="lawyers-lawyer-services">
              <div class="lawyers-service-option">
                <div>15분 전화상담</div>
                <div style="font-size: 11px; color: #6E757C;">20,000원</div>
              </div>
              <div class="lawyers-service-option">소송 서류 작성</div>
              <div class="lawyers-service-option">협의 대행</div>
              <div class="lawyers-service-option">변호사 동행</div>
              <button class="lawyers-booking-button">상담/선임 예약하기</button>
              <div class="lawyers-connection-time">⌛ 1시간 이내 연결</div>
            </div>
          </div>
          
          <!-- 더보기 버튼 -->
          <div style="padding: 10px 0; background: white; border-radius: 8px; border: 1px solid #DCE0E4; display: flex; justify-content: center; align-items: center; gap: 6px; cursor: pointer;">
            <span style="color: #464C53; font-size: 17px; font-weight: 400;">더보기</span>
            <div style="width: 18px; height: 18px; color: #6E757C;">→</div>
          </div>
        </div>
      </section>
    </div>

    <!-- 사이드바 -->
    <aside class="lawyers-sidebar">
      <!-- 인기 변호사 -->
      <div class="lawyers-sidebar-card">
        <div class="lawyers-sidebar-card-header">
          <h3 class="lawyers-sidebar-card-title">인기 변호사</h3>
          <p class="lawyers-sidebar-card-description">많은 고객이 선택한 변호사</p>
        </div>
        <div class="lawyers-sidebar-card-content">
          <div class="lawyers-popular-lawyers">
            <div class="lawyers-popular-lawyer-item">
              <div class="lawyers-lawyer-avatar">
                <img src="https://picsum.photos/40/40?random=1" alt="변호사 1">
              </div>
              <div class="lawyers-lawyer-info">
                <div class="lawyers-lawyer-name">김변호사</div>
                <div class="lawyers-lawyer-specialty">형사전문</div>
                <div class="lawyers-lawyer-rating">⭐⭐⭐⭐⭐ (4.9)</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 인기 키워드 -->
      <div class="lawyers-sidebar-card">
        <div class="lawyers-sidebar-card-header">
          <h3 class="lawyers-sidebar-card-title">인기 검색어</h3>
        </div>
        <div class="lawyers-sidebar-card-content">
          <div class="lawyers-popular-keywords">
            <span class="lawyers-keyword-tag">성범죄</span>
            <span class="lawyers-keyword-tag">교통사고</span>
            <span class="lawyers-keyword-tag">이혼</span>
            <span class="lawyers-keyword-tag">부동산</span>
            <span class="lawyers-keyword-tag">사기</span>
            <span class="lawyers-keyword-tag">명예훼손</span>
            <span class="lawyers-keyword-tag">상속</span>
            <span class="lawyers-keyword-tag">노동</span>
          </div>
        </div>
      </div>

      <!-- 프로모션 배너 -->
      <div class="lawyers-sidebar-card lawyers-promo-banner">
        <div class="lawyers-promo-content">
          <h4 class="lawyers-promo-title">첫 상담 50% 할인</h4>
          <p class="lawyers-promo-description">신규 고객 첫 상담 시 50% 할인 혜택을 받으세요</p>
          <button class="lawyers-promo-button">할인 받기</button>
        </div>
      </div>
    </aside>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

                <!-- 변호사 이름과 법무법인 -->
                <div class="lawyers-lawyer-name-section">
                  <h3 class="lawyers-lawyer-name">김정환 변호사</h3>
                  <span class="lawyers-lawyer-firm-info">JY법률사무소 · 관련분야 후기 2개</span>
                </div>
                
                <!-- 전문 분야 -->
                <div class="lawyers-lawyer-specialty">
                  &lt;성매매 전문&gt; 장부단속/성매매협박/성매매처벌 해결책
                </div>
                
                <!-- 해시태그 -->
                <div class="lawyers-lawyer-hashtags">
                  <span class="lawyers-hashtag">#성매매알선</span>
                  <span class="lawyers-hashtag">#장부단속</span>
                </div>
                
                <!-- 연락처 아이콘 -->
                <div class="lawyers-lawyer-contact-icons">
                  <div class="lawyers-contact-icon">📞</div>
                  <div class="lawyers-contact-icon">📧</div>
                  <div class="lawyers-contact-icon">💬</div>
                </div>
              </div>
              
              <!-- 변호사 프로필 이미지 -->
              <div class="lawyers-lawyer-profile-image">
                <img src="https://placehold.co/128x128" alt="김정환 변호사">
              </div>
            </div>
            
            <!-- 간편 문의 라벨 -->
            <div class="lawyers-quick-inquiry-label">간편 문의</div>
            
            <!-- 서비스 옵션 -->
            <div class="lawyers-lawyer-services">
              <div class="lawyers-service-option">
                <div>15분 전화상담</div>
                <div style="font-size: 11px; color: #6E757C;">20,000원</div>
              </div>
              <div class="lawyers-service-option">소송 서류 작성</div>
              <div class="lawyers-service-option">협의 대행</div>
              <div class="lawyers-service-option">변호사 동행</div>
              <button class="lawyers-booking-button">상담/선임 예약하기</button>
              <div class="lawyers-connection-time">⌛ 1시간 이내 연결</div>
            </div>
          </div>
          
          <!-- 더보기 버튼 -->
          <div style="padding: 10px 0; background: white; border-radius: 8px; border: 1px solid #DCE0E4; display: flex; justify-content: center; align-items: center; gap: 6px; cursor: pointer;">
            <span style="color: #464C53; font-size: 17px; font-weight: 400;">더보기</span>
            <div style="width: 18px; height: 18px; color: #6E757C;">→</div>
          </div>
        </div>
      </section>
    </div>

    <!-- 사이드바 -->
    <aside class="lawyers-sidebar">
      <!-- 인기 변호사 -->
      <div class="lawyers-sidebar-card">
        <div class="lawyers-sidebar-card-header">
          <h3 class="lawyers-sidebar-card-title">인기 변호사</h3>
          <p class="lawyers-sidebar-card-description">많은 고객이 선택한 변호사</p>
        </div>
        <div class="lawyers-sidebar-card-content">
          <div class="lawyers-popular-lawyers">
            <div class="lawyers-popular-lawyer-item">
              <div class="lawyers-lawyer-avatar">
                <img src="https://picsum.photos/40/40?random=1" alt="변호사 1">
              </div>
              <div class="lawyers-lawyer-info">
                <div class="lawyers-lawyer-name">김변호사</div>
                <div class="lawyers-lawyer-specialty">형사전문</div>
                <div class="lawyers-lawyer-rating">⭐⭐⭐⭐⭐ (4.9)</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 인기 키워드 -->
      <div class="lawyers-sidebar-card">
        <div class="lawyers-sidebar-card-header">
          <h3 class="lawyers-sidebar-card-title">인기 검색어</h3>
        </div>
        <div class="lawyers-sidebar-card-content">
          <div class="lawyers-popular-keywords">
            <span class="lawyers-keyword-tag">성범죄</span>
            <span class="lawyers-keyword-tag">교통사고</span>
            <span class="lawyers-keyword-tag">이혼</span>
            <span class="lawyers-keyword-tag">부동산</span>
            <span class="lawyers-keyword-tag">사기</span>
            <span class="lawyers-keyword-tag">명예훼손</span>
            <span class="lawyers-keyword-tag">상속</span>
            <span class="lawyers-keyword-tag">노동</span>
          </div>
        </div>
      </div>

      <!-- 프로모션 배너 -->
      <div class="lawyers-sidebar-card lawyers-promo-banner">
        <div class="lawyers-promo-content">
          <h4 class="lawyers-promo-title">첫 상담 50% 할인</h4>
          <p class="lawyers-promo-description">신규 고객 첫 상담 시 50% 할인 혜택을 받으세요</p>
          <button class="lawyers-promo-button">할인 받기</button>
        </div>
      </div>
    </aside>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
