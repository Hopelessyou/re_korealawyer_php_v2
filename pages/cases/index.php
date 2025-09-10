<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 해결사례',
    'description' => '실제 해결된 법률 사례들을 확인해보세요',
    'page_name' => 'cases'  // 해결사례 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<main class="cases-page">
  <div class="cases-container">
    <!-- 페이지 헤더 -->
    <div class="cases-page-header">
      <h1 class="cases-page-title">해결사례</h1>
      <p class="cases-page-description">실제 해결된 법률 사례들을 확인해보세요</p>
    </div>

    <!-- 필터 섹션 -->
    <div class="cases-filters">
      <div class="cases-filter-group">
        <label class="cases-filter-label">분야</label>
        <select class="cases-filter-select">
          <option value="">전체</option>
          <option value="civil">민사</option>
          <option value="criminal">형사</option>
          <option value="labor">노동</option>
          <option value="family">가족</option>
          <option value="realestate">부동산</option>
        </select>
      </div>
      
      <div class="cases-filter-group">
        <label class="cases-filter-label">결과</label>
        <select class="cases-filter-select">
          <option value="">전체</option>
          <option value="win">승소</option>
          <option value="settlement">화해</option>
          <option value="dismissal">기각</option>
        </select>
      </div>
      
      <div class="cases-filter-group">
        <label class="cases-filter-label">정렬</label>
        <select class="cases-filter-select">
          <option value="latest">최신순</option>
          <option value="popular">인기순</option>
          <option value="views">조회순</option>
        </select>
      </div>
    </div>

    <!-- 사례 그리드 -->
    <div class="cases-grid">
      <!-- 사례 카드 1 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category civil">민사</div>
          <div class="cases-case-result win">승소</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">임대차 보증금 반환 소송</h3>
          <p class="cases-case-description">
            임차인이 전세보증금을 돌려받지 못한 사건으로, 임대인의 보증금 반환 거부가 부당함을 입증하여 승소 판결을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합12345</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">보증금:</span>
              <span class="cases-detail-value">5,000만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">소송기간:</span>
              <span class="cases-detail-value">6개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">임대차</span>
            <span class="cases-tag">보증금</span>
            <span class="cases-tag">전세</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,234</span>
            <span class="cases-stat">👍 89</span>
          </div>
          <div class="cases-case-date">2024-03-15</div>
        </div>
      </article>

      <!-- 사례 카드 2 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category criminal">형사</div>
          <div class="cases-case-result win">무죄</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">사기 혐의 무죄 판결</h3>
          <p class="cases-case-description">
            부동산 거래 관련 사기 혐의로 기소된 사건에서, 피고인의 주관적 고의가 없음을 입증하여 무죄 판결을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023고합67890</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">피해금액:</span>
              <span class="cases-detail-value">3,000만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">재판기간:</span>
              <span class="cases-detail-value">8개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">사기</span>
            <span class="cases-tag">부동산</span>
            <span class="cases-tag">무죄</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 2,156</span>
            <span class="cases-stat">👍 156</span>
          </div>
          <div class="cases-case-date">2024-02-28</div>
        </div>
      </article>

      <!-- 사례 카드 3 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category labor">노동</div>
          <div class="cases-case-result win">승소</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">부당해고 구제신청</h3>
          <p class="cases-case-description">
            정당한 사유 없이 해고된 근로자의 복직 신청에서, 해고가 부당함을 인정받아 복직과 임금 상당액 지급을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023구인123</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">임금상당액:</span>
              <span class="cases-detail-value">1,200만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">구제기간:</span>
              <span class="cases-detail-value">4개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">부당해고</span>
            <span class="cases-tag">복직</span>
            <span class="cases-tag">임금상당액</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 3,421</span>
            <span class="cases-stat">👍 234</span>
          </div>
          <div class="cases-case-date">2024-01-20</div>
        </div>
      </article>

      <!-- 사례 카드 4 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category family">가족</div>
          <div class="cases-case-result settlement">화해</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">이혼소송 조정 성립</h3>
          <p class="cases-case-description">
            양육비와 재산분할을 둘러싼 이혼소송에서 조정을 통해 당사자 모두가 만족할 수 있는 합의를 이끌어냈습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023조합456</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">양육비:</span>
              <span class="cases-detail-value">월 80만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">조정기간:</span>
              <span class="cases-detail-value">3개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">이혼</span>
            <span class="cases-tag">양육비</span>
            <span class="cases-tag">재산분할</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,876</span>
            <span class="cases-stat">👍 145</span>
          </div>
          <div class="cases-case-date">2023-12-10</div>
        </div>
      </article>

      <!-- 사례 카드 5 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category realestate">부동산</div>
          <div class="cases-case-result win">승소</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">건물명도소송 승소</h3>
          <p class="cases-case-description">
            임차인이 계약 종료 후 퇴거하지 않은 건물명도소송에서 소유권을 바탕으로 명도 명령을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합789</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">건물면적:</span>
              <span class="cases-detail-value">85㎡</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">소송기간:</span>
              <span class="cases-detail-value">5개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">건물명도</span>
            <span class="cases-tag">소유권</span>
            <span class="cases-tag">퇴거</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 2,543</span>
            <span class="cases-stat">👍 198</span>
          </div>
          <div class="cases-case-date">2023-11-25</div>
        </div>
      </article>

      <!-- 사례 카드 6 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category civil">민사</div>
          <div class="cases-case-result settlement">화해</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">손해배상 청구 화해</h3>
          <p class="cases-case-description">
            교통사고로 인한 손해배상 청구소송에서 피해자와 가해자 간의 합의를 통해 화해가 성립되었습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합321</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">배상금액:</span>
              <span class="cases-detail-value">2,500만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">화해기간:</span>
              <span class="cases-detail-value">2개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">교통사고</span>
            <span class="cases-tag">손해배상</span>
            <span class="cases-tag">화해</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,654</span>
            <span class="cases-stat">👍 112</span>
          </div>
          <div class="cases-case-date">2023-10-18</div>
        </div>
      </article>
    </div>

    <!-- 더보기 버튼 -->
    <div class="cases-load-more">
      <button class="cases-load-more-btn">더 많은 사례 보기</button>
    </div>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

        
        <div class="cases-case-content">
          <h3 class="cases-case-title">임대차 보증금 반환 소송</h3>
          <p class="cases-case-description">
            임차인이 전세보증금을 돌려받지 못한 사건으로, 임대인의 보증금 반환 거부가 부당함을 입증하여 승소 판결을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합12345</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">보증금:</span>
              <span class="cases-detail-value">5,000만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">소송기간:</span>
              <span class="cases-detail-value">6개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">임대차</span>
            <span class="cases-tag">보증금</span>
            <span class="cases-tag">전세</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,234</span>
            <span class="cases-stat">👍 89</span>
          </div>
          <div class="cases-case-date">2024-03-15</div>
        </div>
      </article>

      <!-- 사례 카드 2 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category criminal">형사</div>
          <div class="cases-case-result win">무죄</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">사기 혐의 무죄 판결</h3>
          <p class="cases-case-description">
            부동산 거래 관련 사기 혐의로 기소된 사건에서, 피고인의 주관적 고의가 없음을 입증하여 무죄 판결을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023고합67890</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">피해금액:</span>
              <span class="cases-detail-value">3,000만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">재판기간:</span>
              <span class="cases-detail-value">8개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">사기</span>
            <span class="cases-tag">부동산</span>
            <span class="cases-tag">무죄</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 2,156</span>
            <span class="cases-stat">👍 156</span>
          </div>
          <div class="cases-case-date">2024-02-28</div>
        </div>
      </article>

      <!-- 사례 카드 3 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category labor">노동</div>
          <div class="cases-case-result win">승소</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">부당해고 구제신청</h3>
          <p class="cases-case-description">
            정당한 사유 없이 해고된 근로자의 복직 신청에서, 해고가 부당함을 인정받아 복직과 임금 상당액 지급을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023구인123</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">임금상당액:</span>
              <span class="cases-detail-value">1,200만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">구제기간:</span>
              <span class="cases-detail-value">4개월</span>
            </div>
          </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">부당해고</span>
            <span class="cases-tag">복직</span>
            <span class="cases-tag">임금상당액</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 3,421</span>
            <span class="cases-stat">👍 234</span>
          </div>
          <div class="cases-case-date">2024-01-20</div>
        </div>
      </article>

      <!-- 사례 카드 4 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category family">가족</div>
          <div class="cases-case-result settlement">화해</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">이혼소송 조정 성립</h3>
          <p class="cases-case-description">
            양육비와 재산분할을 둘러싼 이혼소송에서 조정을 통해 당사자 모두가 만족할 수 있는 합의를 이끌어냈습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023조합456</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">양육비:</span>
              <span class="cases-detail-value">월 80만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">조정기간:</span>
              <span class="cases-detail-value">3개월</span>
            </div>
            </div>
            
          <div class="cases-case-tags">
            <span class="cases-tag">이혼</span>
            <span class="cases-tag">양육비</span>
            <span class="cases-tag">재산분할</span>
                    </div>
                </div>
                
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,876</span>
            <span class="cases-stat">👍 145</span>
          </div>
          <div class="cases-case-date">2023-12-10</div>
                    </div>
      </article>

      <!-- 사례 카드 5 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category realestate">부동산</div>
          <div class="cases-case-result win">승소</div>
                </div>
                
        <div class="cases-case-content">
          <h3 class="cases-case-title">건물명도소송 승소</h3>
          <p class="cases-case-description">
            임차인이 계약 종료 후 퇴거하지 않은 건물명도소송에서 소유권을 바탕으로 명도 명령을 받았습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합789</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">건물면적:</span>
              <span class="cases-detail-value">85㎡</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">소송기간:</span>
              <span class="cases-detail-value">5개월</span>
            </div>
                    </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">건물명도</span>
            <span class="cases-tag">소유권</span>
            <span class="cases-tag">퇴거</span>
                </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 2,543</span>
            <span class="cases-stat">👍 198</span>
          </div>
          <div class="cases-case-date">2023-11-25</div>
        </div>
      </article>

      <!-- 사례 카드 6 -->
      <article class="cases-case-card">
        <div class="cases-case-header">
          <div class="cases-case-category civil">민사</div>
          <div class="cases-case-result settlement">화해</div>
        </div>
        
        <div class="cases-case-content">
          <h3 class="cases-case-title">손해배상 청구 화해</h3>
          <p class="cases-case-description">
            교통사고로 인한 손해배상 청구소송에서 피해자와 가해자 간의 합의를 통해 화해가 성립되었습니다.
          </p>
          
          <div class="cases-case-details">
            <div class="cases-case-detail">
              <span class="cases-detail-label">사건번호:</span>
              <span class="cases-detail-value">2023가합321</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">배상금액:</span>
              <span class="cases-detail-value">2,500만원</span>
            </div>
            <div class="cases-case-detail">
              <span class="cases-detail-label">화해기간:</span>
              <span class="cases-detail-value">2개월</span>
            </div>
        </div>
          
          <div class="cases-case-tags">
            <span class="cases-tag">교통사고</span>
            <span class="cases-tag">손해배상</span>
            <span class="cases-tag">화해</span>
          </div>
        </div>
        
        <div class="cases-case-footer">
          <div class="cases-case-stats">
            <span class="cases-stat">👁️ 1,654</span>
            <span class="cases-stat">👍 112</span>
          </div>
          <div class="cases-case-date">2023-10-18</div>
        </div>
      </article>
    </div>

    <!-- 더보기 버튼 -->
    <div class="cases-load-more">
      <button class="cases-load-more-btn">더 많은 사례 보기</button>
    </div>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
