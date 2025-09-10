<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 법률상담',
    'description' => '전문 변호사와의 무료 법률상담 서비스',
    'page_name' => 'qna'  // QNA 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<main class="qna-page" aria-label="분야 선택">
  <div class="qna-top-wrap">
    <section class="qna-cat-box" role="list" aria-label="법률 분야">
      <div class="qna-cats">
        <!-- 1행 -->
        <div class="qna-cat" role="listitem">형사·범죄</div>
        <div class="qna-cat">사기·횡령</div>
        <div class="qna-cat">성범죄</div>
        <div class="qna-cat">음주·교통사고</div>
        <div class="qna-cat">폭행·상해</div>
        <div class="qna-cat">민사</div>
        <div class="qna-cat">금전·계약</div>
        <div class="qna-cat">이혼·가정</div>
        <div class="qna-cat">부동산·임대차</div>
        <div class="qna-cat">상속</div>
        <!-- 2행 -->
        <div class="qna-cat">행정</div>
        <div class="qna-cat">노무</div>
        <div class="qna-cat">세무</div>
        <div class="qna-cat">지적재산권</div>
        <div class="qna-cat">의료</div>
        <div class="qna-cat">기업업무</div>
        <div class="qna-cat">국제·외국인</div>
        <div class="qna-cat">코인·NFT</div>
        <div class="qna-cat">재판분쟁</div>
        <div class="qna-cat">기타 의뢰</div>
      </div>
    </section>
  </div>

  <!-- 전략서 섹션: 좌 리스트 + 우 상담 안내 -->
  <section class="qna-section-strategy" aria-label="법률문제 해결을 위한 전략서">
    <div class="qna-strategy-wrap">
      <div class="qna-strategy-grid">
        <!-- 좌 카드 -->
        <article class="qna-s-card">
          <div class="qna-s-head">
            <div class="qna-s-title"><span class="qna-ico">🎼</span> 법률문제 해결을 위한 전략서</div>
            <div class="qna-s-badges">
              <span class="qna-s-badge">관련도 높음</span>
              <span class="qna-s-ad">광고</span>
            </div>
          </div>
          <div class="qna-s-list">
            <!-- 아이템 1 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">⭐ 성매매 "모든 사건" 기소유예 — 무수한 상담후기/검증된 변호사</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb" aria-hidden="true"></div>
                <div class="qna-s-lawyer">김준환 변호사</div>
              </div>
            </div>
            <!-- 아이템 2 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">실제아동이 나이를 알려줬다고 진술했지만 성인 성매매로 처분 사례</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">박선하 변호사</div>
              </div>
            </div>
            <!-- 아이템 3 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">성매매, 돈을 주고 성을 산다? 전과 안 남는 방법</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 4 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">성매매, 재범하지 않을 것을 피력하며 기소유예</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 5 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">마사지 받으러 갔다가 성매매로 입건? \'무혐의\' 가능</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 6 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">성매매 혐의로 두려웠던 의뢰자, 기소유예에 이끌어낸 사례!</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">유선종 변호사</div>
              </div>
            </div>
          </div>
        </article>

        <!-- 우측 상담 안내 카드 -->
        <aside class="qna-c-card" aria-label="원하는 시간, 원하는 방식으로">
          <div class="qna-c-head">원하는 시간, 원하는 방식으로</div>
          <div class="qna-c-sub">전문 변호사에게 상담을 받아보세요.</div>
          <div class="qna-c-list">
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico" aria-hidden="true"></div><div class="qna-c-ttl">부담없이 진단받는 <strong>15분 전화상담</strong></div></div><div class="qna-c-arr">›</div></div>
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico"></div><div class="qna-c-ttl">원하는 단계만 이용하는 <strong>단계별 의뢰</strong></div></div><div class="qna-c-arr">›</div></div>
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico"></div><div class="qna-c-ttl">확실한 법률문서를 위한 <strong>법률 문서 작성</strong></div></div><div class="qna-c-arr">›</div></div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- 게시판 섹션(다크 보드 + 사이드바) -->
  <section class="qna-section-board" aria-label="전체 게시판">
    <div class="qna-board-wrap">
      <div class="qna-board-grid">
        <!-- 좌: 게시판 섹션 -->
        <div class="qna-bd-left">
          <!-- 게시판 영역 -->
          <section class="qna-board-section" aria-label="게시판">
            <h2 class="qna-bd-head">전체</h2>
            <div class="qna-bd-header">
              <div class="qna-bd-tabs">
                <button type="button" class="qna-bd-tab active" aria-pressed="true">정확도 순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">최신 답변순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">최신 질문순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">인기순</button>
              </div>
              <div class="qna-bd-tool">
                <form class="qna-bd-search" method="GET" action="#">
                  <input id="qna-board-search" name="query" placeholder="검색어를 입력하세요" autocomplete="off"/>
                  <button type="submit">검색</button>
                </form>
              </div>
            </div>

            <div class="qna-posts">
              <!-- 샘플 게시글 -->
              <article class="qna-post">
                <div class="qna-p-cat">성범죄</div>
                <div class="qna-p-title">
                  <a href="#">성매매 혐의로 입건되었는데 어떻게 해야 할까요?</a>
                </div>
                <p class="qna-p-ex">경찰서에서 성매매 혐의로 입건되었습니다. 어떻게 대응해야 할지 모르겠어요...</p>
                <div class="qna-p-meta">
                  <span>조회수 1,234</span>
                  <span>댓글 5</span>
                  <span class="qna-p-date">2024-01-15 작성</span>
                </div>
              </article>
              
              <article class="qna-post">
                <div class="qna-p-cat">교통사고</div>
                <div class="qna-p-title">
                  <a href="#">교통사고 합의금이 너무 높은 것 같습니다</a>
                </div>
                <p class="qna-p-ex">교통사고로 인한 합의금이 예상보다 높게 책정되었습니다. 합리적인 금액은 얼마인지...</p>
                <div class="qna-p-meta">
                  <span>조회수 856</span>
                  <span>댓글 3</span>
                  <span class="qna-p-date">2024-01-14 작성</span>
                </div>
              </article>

              <div class="qna-bd-more"><button type="button">더보기</button></div>
            </div>
          </section>
        </div>

        <!-- 우: 사이드바 -->
        <div class="qna-sidebar">
          <div class="qna-sidebar-card">
            <h3>인기 변호사</h3>
            <div class="qna-popular-lawyers">
              <div class="qna-popular-lawyer-item">
                <div class="qna-lawyer-avatar">
                  <img src="https://picsum.photos/40/40?random=1" alt="변호사 1">
                </div>
                <div class="qna-lawyer-info">
                  <div class="qna-lawyer-name">김변호사</div>
                  <div class="qna-lawyer-specialty">형사전문</div>
                  <div class="qna-lawyer-rating">⭐⭐⭐⭐⭐ (4.9)</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 4 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">성매매, 재범하지 않을 것을 피력하며 기소유예</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 5 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">마사지 받으러 갔다가 성매매로 입건? \'무혐의\' 가능</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">이재용 변호사</div>
              </div>
            </div>
            <!-- 아이템 6 -->
            <div class="qna-s-item">
              <div class="qna-s-left">
                <div class="qna-s-kicker">해결사례</div>
                <div class="qna-s-ttl">성매매 혐의로 두려웠던 의뢰자, 기소유예에 이끌어낸 사례!</div>
              </div>
              <div class="qna-s-right">
                <div class="qna-s-thumb"></div>
                <div class="qna-s-lawyer">유선종 변호사</div>
              </div>
            </div>
          </div>
        </article>

        <!-- 우측 상담 안내 카드 -->
        <aside class="qna-c-card" aria-label="원하는 시간, 원하는 방식으로">
          <div class="qna-c-head">원하는 시간, 원하는 방식으로</div>
          <div class="qna-c-sub">전문 변호사에게 상담을 받아보세요.</div>
          <div class="qna-c-list">
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico" aria-hidden="true"></div><div class="qna-c-ttl">부담없이 진단받는 <strong>15분 전화상담</strong></div></div><div class="qna-c-arr">›</div></div>
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico"></div><div class="qna-c-ttl">원하는 단계만 이용하는 <strong>단계별 의뢰</strong></div></div><div class="qna-c-arr">›</div></div>
            <div class="qna-c-item"><div class="qna-c-left"><div class="qna-c-ico"></div><div class="qna-c-ttl">확실한 법률문서를 위한 <strong>법률 문서 작성</strong></div></div><div class="qna-c-arr">›</div></div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- 게시판 섹션(다크 보드 + 사이드바) -->
  <section class="qna-section-board" aria-label="전체 게시판">
    <div class="qna-board-wrap">
      <div class="qna-board-grid">
        <!-- 좌: 게시판 섹션 -->
        <div class="qna-bd-left">
          <!-- 게시판 영역 -->
          <section class="qna-board-section" aria-label="게시판">
            <h2 class="qna-bd-head">전체</h2>
            <div class="qna-bd-header">
              <div class="qna-bd-tabs">
                <button type="button" class="qna-bd-tab active" aria-pressed="true">정확도 순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">최신 답변순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">최신 질문순</button>
                <button type="button" class="qna-bd-tab" aria-pressed="false">인기순</button>
              </div>
              <div class="qna-bd-tool">
                <form class="qna-bd-search" method="GET" action="#">
                  <input id="qna-board-search" name="query" placeholder="검색어를 입력하세요" autocomplete="off"/>
                  <button type="submit">검색</button>
                </form>
              </div>
            </div>

            <div class="qna-posts">
              <!-- 샘플 게시글 -->
              <article class="qna-post">
                <div class="qna-p-cat">성범죄</div>
                <div class="qna-p-title">
                  <a href="#">성매매 혐의로 입건되었는데 어떻게 해야 할까요?</a>
                </div>
                <p class="qna-p-ex">경찰서에서 성매매 혐의로 입건되었습니다. 어떻게 대응해야 할지 모르겠어요...</p>
                <div class="qna-p-meta">
                  <span>조회수 1,234</span>
                  <span>댓글 5</span>
                  <span class="qna-p-date">2024-01-15 작성</span>
                </div>
              </article>
              
              <article class="qna-post">
                <div class="qna-p-cat">교통사고</div>
                <div class="qna-p-title">
                  <a href="#">교통사고 합의금이 너무 높은 것 같습니다</a>
                </div>
                <p class="qna-p-ex">교통사고로 인한 합의금이 예상보다 높게 책정되었습니다. 합리적인 금액은 얼마인지...</p>
                <div class="qna-p-meta">
                  <span>조회수 856</span>
                  <span>댓글 3</span>
                  <span class="qna-p-date">2024-01-14 작성</span>
                </div>
              </article>

              <div class="qna-bd-more"><button type="button">더보기</button></div>
            </div>
          </section>
        </div>

        <!-- 우: 사이드바 -->
        <div class="qna-sidebar">
          <div class="qna-sidebar-card">
            <h3>인기 변호사</h3>
            <div class="qna-popular-lawyers">
              <div class="qna-popular-lawyer-item">
                <div class="qna-lawyer-avatar">
                  <img src="https://picsum.photos/40/40?random=1" alt="변호사 1">
                </div>
                <div class="qna-lawyer-info">
                  <div class="qna-lawyer-name">김변호사</div>
                  <div class="qna-lawyer-specialty">형사전문</div>
                  <div class="qna-lawyer-rating">⭐⭐⭐⭐⭐ (4.9)</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
