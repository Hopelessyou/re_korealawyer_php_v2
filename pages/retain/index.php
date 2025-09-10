<?php
require_once '../../config.php';
require_once '../../includes/functions.php';
require_once '../../components/ComponentLoader.php';

// 컴포넌트 로더 초기화
ComponentLoader::init(__DIR__ . '/../../components');

// 레이아웃 설정
$layoutConfig = [
    'title' => SITE_NAME . ' - 단계별선임',
    'description' => '법률 문제의 단계에 따라 적합한 변호사를 찾아보세요',
    'page_name' => 'retain'  // 단계별선임 페이지 CSS 자동 로드
];

// 메인 콘텐츠
$mainContent = '
<div class="retain-page" aria-label="단계별 선임">
  <h1 class="retain-title">단계별 선임으로 필요한 서비스만 이용해 보세요</h1>

  <div class="retain-tabs" role="tablist">
    <button class="retain-tab active" aria-selected="true">
      <span class="retain-tab-icon">⚖️</span>
      <span class="retain-tab-text">형사사건</span>
    </button>
    <button class="retain-tab" aria-selected="false">
      <span class="retain-tab-icon">📋</span>
      <span class="retain-tab-text">민사사건</span>
    </button>
  </div>

  <!-- 주요 분야 카테고리(형사) -->
  <div class="retain-categories-section">
    <h3 class="retain-categories-title">주요 분야</h3>
    <div class="retain-categories criminal-categories" aria-label="주요 분야">
      <span class="retain-category-chip">
        <span class="retain-category-icon">🚨</span>
        <span class="retain-category-text">형사·범죄</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">💰</span>
        <span class="retain-category-text">사기·횡령</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">⚖️</span>
        <span class="retain-category-text">성범죄</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">🚗</span>
        <span class="retain-category-text">음주·교통사고</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">📋</span>
        <span class="retain-category-text">형사절차</span>
      </span>
    </div>
  </div>

  <!-- 주요 분야 카테고리(민사) -->
  <div class="retain-categories-section civil-categories-section" style="display: none;">
    <h3 class="retain-categories-title">주요 분야</h3>
    <div class="retain-categories civil-categories" aria-label="주요 분야">
      <span class="retain-category-chip">
        <span class="retain-category-icon">💵</span>
        <span class="retain-category-text">금전청구</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">🏠</span>
        <span class="retain-category-text">부동산</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">⚖️</span>
        <span class="retain-category-text">손해배상청구</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">💔</span>
        <span class="retain-category-text">이혼(재판상 이혼)</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">👶</span>
        <span class="retain-category-text">친권·양육권</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">📄</span>
        <span class="retain-category-text">계약해제·해지</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">🛡️</span>
        <span class="retain-category-text">보험금청구</span>
      </span>
    </div>
  </div>

  <!-- 단계별 서비스 선택 -->
  <div class="retain-steps-section">
    <h3 class="retain-steps-title">단계별 서비스 선택</h3>
    <p class="retain-steps-description">법률 문제 해결 과정을 단계별로 나누어 필요한 서비스만 선택하세요</p>
  </div>

  <div class="retain-steps criminal-steps">
    <!-- 1단계 -->
    <section class="retain-step" aria-label="경찰 조사 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">1</span>
        <div class="retain-step-info">
          <div class="retain-step-title">경찰 조사 단계</div>
          <div class="retain-step-description">초동수사 및 의뢰인 인정여부 결정</div>
        </div>
      </div>

      <div class="retain-service-group" id="complaint">
        <div class="retain-service-label">고소/고발 접수</div>
        <div class="retain-service-list" role="radiogroup" aria-label="고소/고발 접수">
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">형사 사건 상담</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">고소장 작성</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">소장 접수 대행</button>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 개시 및 피의자 신분 전환</div>
        <div class="retain-service-list">
          <div class="retain-service-item">피의자 조사 입회</div>
          <div class="retain-service-item">체포/구속 긴급대응</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 종결</div>
        <div class="retain-service-list">
          <div class="retain-service-item">혐의없음 합의</div>
          <div class="retain-service-item">합의서 작성</div>
        </div>
      </div>
    </section>

    <!-- 2단계 -->
    <section class="retain-step" aria-label="검찰 조사 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">2</span>
        <div class="retain-step-info">
          <div class="retain-step-title">검찰 조사 단계</div>
          <div class="retain-step-description">보완수사 및 기소 여부 최종 결정</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">사건 송치</div>
        <div class="retain-service-list">
          <div class="retain-service-item">검찰 조사 입회</div>
          <div class="retain-service-item">구속영장실질심사 변호</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">검찰 보완 수사</div>
        <div class="retain-service-list">
          <div class="retain-service-item">보석 신청</div>
          <div class="retain-service-item">피해자와의 합의 대리</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 종결</div>
        <div class="retain-service-list">
          <div class="retain-service-item">합의로 기소유예</div>
          <div class="retain-service-item">반성문/탄원서 작성</div>
        </div>
      </div>
    </section>

    <!-- 3단계 -->
    <section class="retain-step" aria-label="공판(법원) 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">3</span>
        <div class="retain-step-info">
          <div class="retain-step-title">공판(법원)단계</div>
          <div class="retain-step-description">유무죄 및 형량 판단</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">공판 준비</div>
        <div class="retain-service-list">
          <div class="retain-service-item">형사 공판 준비</div>
          <div class="retain-service-item">탄원서/반성문 작성</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">공판 절차</div>
        <div class="retain-service-list">
          <div class="retain-service-item">증거조사/증인신문</div>
          <div class="retain-service-item">형사 재판 출석 변호</div>
          <div class="retain-service-item">양형자료 수집·제출</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">판결 및 상소</div>
        <div class="retain-service-list">
          <div class="retain-service-item">항소·이유서 작성</div>
          <div class="retain-service-item">상고 이유서 작성</div>
        </div>
      </div>
    </section>
  </div>

  <!-- 3단 단계 카드 (민사) -->
  <div class="retain-steps civil-steps" style="display: none;">
    <!-- 1단계 -->
    <section class="retain-step" aria-label="소송 전 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">1</span>
        <div class="retain-step-info">
          <div class="retain-step-title">소송 전 단계</div>
          <div class="retain-step-description">소송 진행 전 사전 준비</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">소송 서류 준비</div>
        <div class="retain-service-list" role="radiogroup" aria-label="소송 서류 준비">
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">피해 범위, 보상액 등 산정</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">소장 작성</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">답변서 작성</button>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">보전 처분</div>
        <div class="retain-service-list">
          <div class="retain-service-item">소송 전 재산 처분 방지</div>
          <div class="retain-service-item">가처분</div>
          <div class="retain-service-item">가압류</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">기타</div>
        <div class="retain-service-list">
          <div class="retain-service-item">기타 소송</div>
          <div class="retain-service-item">소액심판청구(3,000만원 이하)</div>
        </div>
      </div>
    </section>

    <!-- 2단계 -->
    <section class="retain-step" aria-label="소송 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">2</span>
        <div class="retain-step-info">
          <div class="retain-step-title">소송 단계</div>
          <div class="retain-step-description">재판 진행 중</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">재판 대응</div>
        <div class="retain-service-list">
          <div class="retain-service-item">법적 분쟁에 대한 조치</div>
          <div class="retain-service-item">쟁점 및 증거 정리</div>
          <div class="retain-service-item">변호사 재판 출석</div>
          <div class="retain-service-item">조정 절차 대리인</div>
        </div>
      </div>
    </section>

    <!-- 3단계 -->
    <section class="retain-step" aria-label="판결 및 집행절차">
      <div class="retain-step-header">
        <span class="retain-step-badge">3</span>
        <div class="retain-step-info">
          <div class="retain-step-title">판결 및 집행절차</div>
          <div class="retain-step-description">최종 판결</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">판결 후 대응 절차</div>
        <div class="retain-service-list">
          <div class="retain-service-item">승소, 패소시 대응</div>
          <div class="retain-service-item">항소이유서 작성</div>
          <div class="retain-service-item">상고 이유서 작성</div>
          <div class="retain-service-item">강제집행</div>
        </div>
      </div>
    </section>
  </div>

  <div class="retain-footer">
    <div class="retain-footer-info">
      <p class="retain-footer-text">선택한 서비스에 대한 상세 정보를 확인하세요</p>
    </div>
    <button class="retain-next-button">
      <span class="retain-next-text">선택 완료</span>
      <span class="retain-next-icon">→</span>
    </button>
  </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>

      <span class="retain-category-chip">
        <span class="retain-category-icon">⚖️</span>
        <span class="retain-category-text">손해배상청구</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">💔</span>
        <span class="retain-category-text">이혼(재판상 이혼)</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">👶</span>
        <span class="retain-category-text">친권·양육권</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">📄</span>
        <span class="retain-category-text">계약해제·해지</span>
      </span>
      <span class="retain-category-chip">
        <span class="retain-category-icon">🛡️</span>
        <span class="retain-category-text">보험금청구</span>
      </span>
    </div>
  </div>

  <!-- 단계별 서비스 선택 -->
  <div class="retain-steps-section">
    <h3 class="retain-steps-title">단계별 서비스 선택</h3>
    <p class="retain-steps-description">법률 문제 해결 과정을 단계별로 나누어 필요한 서비스만 선택하세요</p>
  </div>

  <div class="retain-steps criminal-steps">
    <!-- 1단계 -->
    <section class="retain-step" aria-label="경찰 조사 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">1</span>
        <div class="retain-step-info">
          <div class="retain-step-title">경찰 조사 단계</div>
          <div class="retain-step-description">초동수사 및 의뢰인 인정여부 결정</div>
        </div>
      </div>

      <div class="retain-service-group" id="complaint">
        <div class="retain-service-label">고소/고발 접수</div>
        <div class="retain-service-list" role="radiogroup" aria-label="고소/고발 접수">
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">형사 사건 상담</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">고소장 작성</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">소장 접수 대행</button>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 개시 및 피의자 신분 전환</div>
        <div class="retain-service-list">
          <div class="retain-service-item">피의자 조사 입회</div>
          <div class="retain-service-item">체포/구속 긴급대응</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 종결</div>
        <div class="retain-service-list">
          <div class="retain-service-item">혐의없음 합의</div>
          <div class="retain-service-item">합의서 작성</div>
        </div>
      </div>
    </section>

    <!-- 2단계 -->
    <section class="retain-step" aria-label="검찰 조사 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">2</span>
        <div class="retain-step-info">
          <div class="retain-step-title">검찰 조사 단계</div>
          <div class="retain-step-description">보완수사 및 기소 여부 최종 결정</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">사건 송치</div>
        <div class="retain-service-list">
          <div class="retain-service-item">검찰 조사 입회</div>
          <div class="retain-service-item">구속영장실질심사 변호</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">검찰 보완 수사</div>
        <div class="retain-service-list">
          <div class="retain-service-item">보석 신청</div>
          <div class="retain-service-item">피해자와의 합의 대리</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">수사 종결</div>
        <div class="retain-service-list">
          <div class="retain-service-item">합의로 기소유예</div>
          <div class="retain-service-item">반성문/탄원서 작성</div>
        </div>
      </div>
    </section>

    <!-- 3단계 -->
    <section class="retain-step" aria-label="공판(법원) 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">3</span>
        <div class="retain-step-info">
          <div class="retain-step-title">공판(법원)단계</div>
          <div class="retain-step-description">유무죄 및 형량 판단</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">공판 준비</div>
        <div class="retain-service-list">
          <div class="retain-service-item">형사 공판 준비</div>
          <div class="retain-service-item">탄원서/반성문 작성</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">공판 절차</div>
        <div class="retain-service-list">
          <div class="retain-service-item">증거조사/증인신문</div>
          <div class="retain-service-item">형사 재판 출석 변호</div>
          <div class="retain-service-item">양형자료 수집·제출</div>
        </div>
      </div>

      <div class="retain-service-group">
        <div class="retain-service-label">판결 및 상소</div>
        <div class="retain-service-list">
          <div class="retain-service-item">항소·이유서 작성</div>
          <div class="retain-service-item">상고 이유서 작성</div>
        </div>
      </div>
    </section>
  </div>

  <!-- 3단 단계 카드 (민사) -->
  <div class="retain-steps civil-steps" style="display: none;">
    <!-- 1단계 -->
    <section class="retain-step" aria-label="소송 전 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">1</span>
        <div class="retain-step-info">
          <div class="retain-step-title">소송 전 단계</div>
          <div class="retain-step-description">소송 진행 전 사전 준비</div>
        </div>
            </div>
            
      <div class="retain-service-group">
        <div class="retain-service-label">소송 서류 준비</div>
        <div class="retain-service-list" role="radiogroup" aria-label="소송 서류 준비">
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">피해 범위, 보상액 등 산정</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">소장 작성</button>
          <button type="button" class="retain-service-option" role="radio" aria-checked="false">답변서 작성</button>
        </div>
                </div>
                
      <div class="retain-service-group">
        <div class="retain-service-label">보전 처분</div>
        <div class="retain-service-list">
          <div class="retain-service-item">소송 전 재산 처분 방지</div>
          <div class="retain-service-item">가처분</div>
          <div class="retain-service-item">가압류</div>
        </div>
                </div>
                
      <div class="retain-service-group">
        <div class="retain-service-label">기타</div>
        <div class="retain-service-list">
          <div class="retain-service-item">기타 소송</div>
          <div class="retain-service-item">소액심판청구(3,000만원 이하)</div>
        </div>
      </div>
    </section>

    <!-- 2단계 -->
    <section class="retain-step" aria-label="소송 단계">
      <div class="retain-step-header">
        <span class="retain-step-badge">2</span>
        <div class="retain-step-info">
          <div class="retain-step-title">소송 단계</div>
          <div class="retain-step-description">재판 진행 중</div>
                </div>
                </div>
                
      <div class="retain-service-group">
        <div class="retain-service-label">재판 대응</div>
        <div class="retain-service-list">
          <div class="retain-service-item">법적 분쟁에 대한 조치</div>
          <div class="retain-service-item">쟁점 및 증거 정리</div>
          <div class="retain-service-item">변호사 재판 출석</div>
          <div class="retain-service-item">조정 절차 대리인</div>
            </div>
        </div>
    </section>

    <!-- 3단계 -->
    <section class="retain-step" aria-label="판결 및 집행절차">
      <div class="retain-step-header">
        <span class="retain-step-badge">3</span>
        <div class="retain-step-info">
          <div class="retain-step-title">판결 및 집행절차</div>
          <div class="retain-step-description">최종 판결</div>
        </div>
                </div>
                
      <div class="retain-service-group">
        <div class="retain-service-label">판결 후 대응 절차</div>
        <div class="retain-service-list">
          <div class="retain-service-item">승소, 패소시 대응</div>
          <div class="retain-service-item">항소이유서 작성</div>
          <div class="retain-service-item">상고 이유서 작성</div>
          <div class="retain-service-item">강제집행</div>
                </div>
            </div>
    </section>
  </div>

  <div class="retain-footer">
    <div class="retain-footer-info">
      <p class="retain-footer-text">선택한 서비스에 대한 상세 정보를 확인하세요</p>
    </div>
    <button class="retain-next-button">
      <span class="retain-next-text">선택 완료</span>
      <span class="retain-next-icon">→</span>
    </button>
        </div>
</div>';

// 레이아웃 렌더링
$layout = ComponentLoader::load('Layout', $layoutConfig);
echo $layout->render($mainContent);
?>
