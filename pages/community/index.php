<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 커뮤니티',
    'description' => '법률 관련 정보를 공유하고 소통해보세요',
    'page_name' => 'community'  // 커뮤니티 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<main class="community-page">
  <div class="community-container">
    <!-- 페이지 헤더 -->
    <div class="community-page-header">
      <h1 class="community-page-title">커뮤니티</h1>
      <p class="community-page-description">법률 관련 정보를 공유하고 소통해보세요</p>
    </div>

    <!-- 커뮤니티 섹션 그리드 -->
    <div class="community-sections-grid">
      <!-- 자유게시판 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">💬</div>
          <h2 class="community-section-title">자유게시판</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            법률 관련 자유로운 의견 교환과 정보 공유를 위한 공간입니다.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">1,234</span>
              <span class="community-stat-label">게시글</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">5,678</span>
              <span class="community-stat-label">댓글</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">최근 게시글</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">부동산 계약 관련 문의드립니다</a>
                <span class="community-recent-date">2시간 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">근로계약서 검토 부탁드려요</a>
                <span class="community-recent-date">5시간 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">이혼 절차에 대해 알고 싶습니다</a>
                <span class="community-recent-date">1일 전</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="free.php" class="community-section-btn primary">게시판 보기</a>
          <a href="free.php?action=write" class="community-section-btn secondary">글쓰기</a>
        </div>
      </section>

      <!-- Q&A 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">❓</div>
          <h2 class="community-section-title">법률 Q&A</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            법률 전문가와 일반인들이 함께하는 질문과 답변 공간입니다.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">856</span>
              <span class="community-stat-label">질문</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">2,341</span>
              <span class="community-stat-label">답변</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">최근 질문</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">임대차 보증금 반환 문제</a>
                <span class="community-recent-date">1시간 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">교통사고 손해배상 관련</a>
                <span class="community-recent-date">3시간 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">부당해고 구제신청 방법</a>
                <span class="community-recent-date">6시간 전</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="qna.php" class="community-section-btn primary">Q&A 보기</a>
          <a href="qna.php?action=ask" class="community-section-btn secondary">질문하기</a>
        </div>
      </section>

      <!-- 공지사항 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">📢</div>
          <h2 class="community-section-title">공지사항</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            중요한 공지사항과 서비스 업데이트 정보를 확인하세요.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">45</span>
              <span class="community-stat-label">공지</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">12</span>
              <span class="community-stat-label">이벤트</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">최근 공지</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">[공지] 서비스 점검 안내</a>
                <span class="community-recent-date">1일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">[이벤트] 신규 회원 혜택</a>
                <span class="community-recent-date">3일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">[업데이트] 새로운 기능 추가</a>
                <span class="community-recent-date">1주 전</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="notice.php" class="community-section-btn primary">공지사항 보기</a>
        </div>
      </section>

      <!-- 법률정보 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">📚</div>
          <h2 class="community-section-title">법률정보</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            유용한 법률 정보와 해석, 판례 분석을 공유하는 공간입니다.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">234</span>
              <span class="community-stat-label">정보글</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">89</span>
              <span class="community-stat-label">판례</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">최근 정보</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">2024년 근로기준법 개정사항</a>
                <span class="community-recent-date">2일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">임대차보호법 주요 변경점</a>
                <span class="community-recent-date">4일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">최근 대법원 판례 분석</a>
                <span class="community-recent-date">1주 전</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="legal-info.php" class="community-section-btn primary">정보 보기</a>
          <a href="legal-info.php?action=write" class="community-section-btn secondary">정보 공유</a>
        </div>
      </section>

      <!-- 변호사 상담 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">⚖️</div>
          <h2 class="community-section-title">변호사 상담</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            전문 변호사와의 1:1 상담을 신청하고 상담 후기를 공유하세요.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">156</span>
              <span class="community-stat-label">상담신청</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">98</span>
              <span class="community-stat-label">완료</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">최근 상담</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">부동산 계약 분쟁 상담</a>
                <span class="community-recent-date">1일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">이혼 관련 법적 조언</a>
                <span class="community-recent-date">2일 전</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">교통사고 손해배상 상담</a>
                <span class="community-recent-date">3일 전</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="consultation.php" class="community-section-btn primary">상담 보기</a>
          <a href="consultation.php?action=request" class="community-section-btn secondary">상담 신청</a>
        </div>
      </section>

      <!-- 이벤트 섹션 -->
      <section class="community-section-card">
        <div class="community-section-header">
          <div class="community-section-icon">🎉</div>
          <h2 class="community-section-title">이벤트</h2>
        </div>
        <div class="community-section-content">
          <p class="community-section-description">
            다양한 이벤트와 혜택을 확인하고 참여해보세요.
          </p>
          <div class="community-section-stats">
            <div class="community-stat">
              <span class="community-stat-number">12</span>
              <span class="community-stat-label">진행중</span>
            </div>
            <div class="community-stat">
              <span class="community-stat-number">45</span>
              <span class="community-stat-label">종료</span>
            </div>
          </div>
          <div class="community-section-recent">
            <h4 class="community-recent-title">진행중인 이벤트</h4>
            <ul class="community-recent-list">
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">신규 회원 무료 상담 이벤트</a>
                <span class="community-recent-date">진행중</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">법률문서 작성 할인</a>
                <span class="community-recent-date">진행중</span>
              </li>
              <li class="community-recent-item">
                <a href="#" class="community-recent-link">커뮤니티 활동 포인트 적립</a>
                <span class="community-recent-date">진행중</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="community-section-actions">
          <a href="events.php" class="community-section-btn primary">이벤트 보기</a>
        </div>
      </section>
    </div>

    <!-- 커뮤니티 가이드 -->
    <div class="community-guide">
      <div class="community-guide-header">
        <h2 class="community-guide-title">커뮤니티 이용 가이드</h2>
        <p class="community-guide-description">건전한 커뮤니티 문화를 위해 함께 노력해주세요</p>
      </div>
      
      <div class="community-guide-grid">
        <div class="community-guide-card">
          <div class="community-guide-icon">📝</div>
          <h3 class="community-guide-card-title">글쓰기 가이드</h3>
          <p class="community-guide-card-description">
            명확하고 구체적인 제목과 내용으로 글을 작성해주세요. 개인정보는 공개하지 마세요.
          </p>
        </div>
        
        <div class="community-guide-card">
          <div class="community-guide-icon">💬</div>
          <h3 class="community-guide-card-title">댓글 매너</h3>
          <p class="community-guide-card-description">
            건설적인 댓글을 작성하고, 다른 회원을 존중하는 마음으로 소통해주세요.
          </p>
        </div>
        
        <div class="community-guide-card">
          <div class="community-guide-icon">🔍</div>
          <h3 class="community-guide-card-title">검색 활용</h3>
          <p class="community-guide-card-description">
            비슷한 질문이 있는지 먼저 검색해보고, 중복 게시글 작성을 피해주세요.
          </p>
        </div>
      </div>
    </div>
  </div>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>