<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 로펌',
    'description' => '검증된 로펌을 찾아보세요',
    'page_name' => 'lawfirms'  // 로펌 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<div class="lawfirm-search-page" aria-label="로펌 찾기">
  <div class="lawfirm-page">
    <div class="lawfirm-hero" role="search" aria-label="상단 검색">
      <button class="lawfirm-pill">개인 <span class="lawfirm-caret" aria-hidden="true"></span></button>
      <div class="lawfirm-searchbar">
        <button class="lawfirm-plus" aria-label="추가">+</button>
        <input placeholder="법률 질문, 문서작성 여기서 해결하세요." />
        <button class="lawfirm-send" aria-label="전송">↗</button>
      </div>
    </div>
    <div class="lawfirm-quick">
      <span class="lawfirm-label">자주 사용 되는 문서 :</span>
      <div class="lawfirm-chips">
        <a class="lawfirm-chip" href="#">표준 근로계약서</a>
        <a class="lawfirm-chip" href="#">내용증명 작성</a>
        <a class="lawfirm-chip" href="#">OOO 문서</a>
        <a class="lawfirm-chip" href="#">OOO 문서</a>
        <a class="lawfirm-chip" href="#">OOO 문서</a>
      </div>
    </div>
    
    <!-- ▼ 하위 섹션을 여기에 추가하세요 (메인 + 사이드바 분리) -->
    <div class="lawfirm-layout" aria-label="본문 레이아웃">
      <section class="lawfirm-main" aria-label="메인">
        <div class="lawfirm-content-wrapper">
          <div class="lawfirm-ad-banner">
            <div class="lawfirm-ad-badge">
              <div class="lawfirm-ad-label">광고</div>
            </div>
            <div class="lawfirm-ad-title">AD LAWYERS</div>
          </div>
          <div class="lawfirm-main-content">
            <div class="lawfirm-header">
              <div class="lawfirm-title">로펌</div>
              <div class="lawfirm-category-filter">분야별 ▼</div>
            </div>
            <div class="lawfirm-section">
              <!-- 로펌 헤더 -->
              <div class="lawfirm-card-header">
                <h3 class="lawfirm-card-title">[로티피] 법률상담부터 사건종결까지 직접 진행합니다.</h3>
                <p class="lawfirm-card-description">의뢰인의 눈높이에서 쉽고 친절한 상담을 약속합니다</p>
              </div>

              <!-- 로펌 태그 -->
              <div class="lawfirm-card-tags">
                <span class="lawfirm-tag">최광희 변호사</span>
                <span class="lawfirm-tag">민사사건</span>
                <span class="lawfirm-tag">이혼/상속사건</span>
                <span class="lawfirm-tag">지역주택조합</span>
              </div>

              <!-- 이미지 갤러리 -->
              <div class="lawfirm-card-gallery">
                <div class="lawfirm-gallery-grid">
                  <img src="https://picsum.photos/167/125" alt="로펌 이미지 1" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/224/125" alt="로펌 이미지 2" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/165/125" alt="로펌 이미지 3" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/166/125" alt="로펌 이미지 4" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/166/125" alt="로펌 이미지 5" class="lawfirm-gallery-image">
                </div>
                <button class="lawfirm-gallery-nav-btn">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </div>

              <!-- 상담 CTA -->
              <div class="lawfirm-card-cta">
                <div class="lawfirm-cta-content">
                  <div class="lawfirm-cta-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7293C21.7209 20.9845 21.5573 21.2136 21.3521 21.4019C21.1468 21.5901 20.9046 21.7335 20.6407 21.8227C20.3769 21.9119 20.0974 21.9451 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77382 17.3147 6.72533 15.2662 5.18999 12.85C3.49997 10.2412 2.44824 7.27099 2.11999 4.18C2.095 3.90347 2.12787 3.62476 2.21649 3.36162C2.30512 3.09849 2.44756 2.85669 2.63476 2.65162C2.82196 2.44655 3.0498 2.28271 3.30379 2.17052C3.55777 2.05833 3.83233 2.00026 4.10999 2H7.10999C7.59531 1.99522 8.06679 2.16708 8.43376 2.48353C8.80073 2.79999 9.03996 3.23945 9.10999 3.72C9.23662 4.68007 9.47144 5.62273 9.80999 6.53C9.94454 6.88792 9.97366 7.27691 9.89391 7.65088C9.81415 8.02485 9.62886 8.36811 9.35999 8.64L8.08999 9.91C9.51355 12.4135 11.5865 14.4864 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5775C21.8437 15.9518 22.0122 16.4296 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="lawfirm-cta-text">
                    <span class="lawfirm-cta-title">로펌에 간편 상담을 신청해 보세요</span>
                  </div>
                </div>
                <button class="lawfirm-cta-button">간편 상담 신청</button>
              </div>
            </div>
            <div class="lawfirm-load-more-button">
              <div class="lawfirm-load-more-text">더보기</div>
              <div class="lawfirm-load-more-icon">
                <div class="lawfirm-icon-mask">
                  <div class="lawfirm-icon-fill">
                    <div class="lawfirm-icon-image">
                      <div class="lawfirm-icon-arrow"></div>
                    </div>
                  </div>
                </div>
                <div class="lawfirm-icon-background"></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <aside class="lawfirm-side" aria-label="사이드바">
        <div class="lawfirm-sidebar-card">
          <h3>인기 로펌</h3>
          <div class="lawfirm-popular-lawfirms">
            <div class="lawfirm-popular-lawfirm-item">
              <div class="lawfirm-lawfirm-avatar">
                <img src="https://picsum.photos/40/40?random=1" alt="로펌 1">
              </div>
              <div class="lawfirm-lawfirm-info">
                <div class="lawfirm-lawfirm-name">대한로펌</div>
                <div class="lawfirm-lawfirm-specialty">종합법무</div>
                <div class="lawfirm-lawfirm-rating">⭐⭐⭐⭐⭐ (4.9)</div>
              </div>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

              <!-- 로펌 태그 -->
              <div class="lawfirm-card-tags">
                <span class="lawfirm-tag">최광희 변호사</span>
                <span class="lawfirm-tag">민사사건</span>
                <span class="lawfirm-tag">이혼/상속사건</span>
                <span class="lawfirm-tag">지역주택조합</span>
              </div>

              <!-- 이미지 갤러리 -->
              <div class="lawfirm-card-gallery">
                <div class="lawfirm-gallery-grid">
                  <img src="https://picsum.photos/167/125" alt="로펌 이미지 1" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/224/125" alt="로펌 이미지 2" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/165/125" alt="로펌 이미지 3" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/166/125" alt="로펌 이미지 4" class="lawfirm-gallery-image">
                  <img src="https://picsum.photos/166/125" alt="로펌 이미지 5" class="lawfirm-gallery-image">
                </div>
                <button class="lawfirm-gallery-nav-btn">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 4L10 8L6 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                  </svg>
                </button>
              </div>

              <!-- 상담 CTA -->
              <div class="lawfirm-card-cta">
                <div class="lawfirm-cta-content">
                  <div class="lawfirm-cta-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M22 16.92V19.92C22.0011 20.1985 21.9441 20.4742 21.8325 20.7293C21.7209 20.9845 21.5573 21.2136 21.3521 21.4019C21.1468 21.5901 20.9046 21.7335 20.6407 21.8227C20.3769 21.9119 20.0974 21.9451 19.82 21.92C16.7428 21.5856 13.787 20.5341 11.19 18.85C8.77382 17.3147 6.72533 15.2662 5.18999 12.85C3.49997 10.2412 2.44824 7.27099 2.11999 4.18C2.095 3.90347 2.12787 3.62476 2.21649 3.36162C2.30512 3.09849 2.44756 2.85669 2.63476 2.65162C2.82196 2.44655 3.0498 2.28271 3.30379 2.17052C3.55777 2.05833 3.83233 2.00026 4.10999 2H7.10999C7.59531 1.99522 8.06679 2.16708 8.43376 2.48353C8.80073 2.79999 9.03996 3.23945 9.10999 3.72C9.23662 4.68007 9.47144 5.62273 9.80999 6.53C9.94454 6.88792 9.97366 7.27691 9.89391 7.65088C9.81415 8.02485 9.62886 8.36811 9.35999 8.64L8.08999 9.91C9.51355 12.4135 11.5865 14.4864 14.09 15.91L15.36 14.64C15.6319 14.3711 15.9751 14.1858 16.3491 14.1061C16.7231 14.0263 17.1121 14.0555 17.47 14.19C18.3773 14.5286 19.3199 14.7634 20.28 14.89C20.7658 14.9585 21.2094 15.2032 21.5265 15.5775C21.8437 15.9518 22.0122 16.4296 22 16.92Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="lawfirm-cta-text">
                    <span class="lawfirm-cta-title">로펌에 간편 상담을 신청해 보세요</span>
                  </div>
                </div>
                <button class="lawfirm-cta-button">간편 상담 신청</button>
              </div>
            </div>
            <div class="lawfirm-load-more-button">
              <div class="lawfirm-load-more-text">더보기</div>
              <div class="lawfirm-load-more-icon">
                <div class="lawfirm-icon-mask">
                  <div class="lawfirm-icon-fill">
                    <div class="lawfirm-icon-image">
                      <div class="lawfirm-icon-arrow"></div>
                    </div>
                  </div>
                </div>
                <div class="lawfirm-icon-background"></div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <aside class="lawfirm-side" aria-label="사이드바">
        <div class="lawfirm-sidebar-card">
          <h3>인기 로펌</h3>
          <div class="lawfirm-popular-lawfirms">
            <div class="lawfirm-popular-lawfirm-item">
              <div class="lawfirm-lawfirm-avatar">
                <img src="https://picsum.photos/40/40?random=1" alt="로펌 1">
              </div>
              <div class="lawfirm-lawfirm-info">
                <div class="lawfirm-lawfirm-name">대한로펌</div>
                <div class="lawfirm-lawfirm-specialty">종합법무</div>
                <div class="lawfirm-lawfirm-rating">⭐⭐⭐⭐⭐ (4.9)</div>
              </div>
            </div>
          </div>
        </div>
      </aside>
    </div>
  </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
