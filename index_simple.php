<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>변호사닷컴 - 홈</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    
    <style>
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
    </style>
</head>
<body>
    <header class="site-header" role="banner">
        <div class="header-container">
            <!-- 좌측: 로고/브랜드 -->
            <div class="brand">
                <div>
                    <small>쉽고 빠른 무료법률상담</small>
                    <a href="/" aria-label="변호사닷컴 홈">변호사닷컴.</a>
                </div>
            </div>

            <!-- 가운데: 주요 메뉴 -->
            <nav aria-label="주요">
                <ul class="menu">
                    <li><a href="/qna">법률상담</a></li>
                    <li><a href="/lawyers">변호사찾기</a></li>
                    <li><a href="/lawfirms">로펌</a></li>
                    <li><a href="/retain">단계별선임</a></li>
                    <li><a href="/forms">법률문서 작성</a></li>
                    <li><a href="/cases">해결사례</a></li>
                    <li><a href="/wiki">위키</a></li>
                    <li><a href="/community">커뮤니티</a></li>
                </ul>
            </nav>

            <!-- 우측: 검색 / 로그인 / 전화 CTA -->
            <div class="utils" aria-label="사용자 도구">
                <a class="util-btn" href="/search" aria-label="검색">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 10-.71.71l.27.28v.79L20 21.5 21.5 20l-6-6zm-6 0A4.5 4.5 0 1114 9.5 4.5 4.5 0 019.5 14z"/>
                    </svg>
                    <span class="util-label">검색</span>
                </a>

                <a class="util-btn" href="/login" aria-label="로그인">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M12 12a5 5 0 10-5-5 5 5 0 005 5zm0 2c-4.33 0-8 2.17-8 5v1h16v-1c0-2.83-3.67-5-8-5z"/>
                    </svg>
                    <span class="util-label">로그인</span>
                </a>

                <a class="cta-call" href="tel:025376902" aria-label="전화 02-537-6902">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.36 11.36 0 003.56.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h2.5a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.24 1.02l-2.21 2.21z" fill="currentColor"/>
                    </svg>
                    <span>02-537-6902</span>
                </a>
            </div>
        </div>
    </header>
    
    <div class="container">
        <h1>변호사닷컴 테스트 페이지</h1>
        <p>헤더와 푸터가 정상적으로 로드되었습니다.</p>
        <p>현재 시간: <?php echo date('Y-m-d H:i:s'); ?></p>
        
        <h2>서비스 소개</h2>
        <ul>
            <li><a href="/qna">법률상담</a></li>
            <li><a href="/lawyers">변호사찾기</a></li>
            <li><a href="/lawfirms">로펌</a></li>
            <li><a href="/retain">단계별선임</a></li>
            <li><a href="/forms">법률문서 작성</a></li>
            <li><a href="/cases">해결사례</a></li>
            <li><a href="/wiki">위키</a></li>
            <li><a href="/community">커뮤니티</a></li>
        </ul>
    </div>
    
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="left-col">
                    <ul class="foot-links">
                        <li><a href="/about">회사소개</a></li>
                        <li><a href="/privacy">개인정보처리방침</a></li>
                        <li><a href="/terms">이용약관</a></li>
                        <li><a href="/contact">문의하기</a></li>
                    </ul>
                    <div class="contact">
                        <p><strong>변호사닷컴</strong></p>
                        <p>서울특별시 강남구 테헤란로 123</p>
                        <p>전화: 02-537-6902 | 이메일: info@korea-lawyer.com</p>
                        <small>사업자등록번호: 123-45-67890</small>
                    </div>
                </div>
                <div class="notice">
                    <h3>공지사항</h3>
                    <ul class="notice-list">
                        <li>
                            <a href="/notice/1">서비스 이용 안내</a>
                            <span class="date">2024-01-15</span>
                        </li>
                        <li>
                            <a href="/notice/2">개인정보처리방침 변경</a>
                            <span class="date">2024-01-10</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="disclaimer">
                본 사이트는 법률 정보 제공을 목적으로 하며, 구체적인 법률 상담은 전문 변호사와 직접 상담하시기 바랍니다.
                제공되는 정보는 참고용이며, 법적 효력이 없을 수 있습니다.
            </div>
            
            <div class="footer-bottom">
                <div class="brand-footer">
                    <small>© 2024</small>
                    <strong>변호사닷컴</strong>
                </div>
                <ul class="social">
                    <li><a href="#" aria-label="페이스북">f</a></li>
                    <li><a href="#" aria-label="트위터">t</a></li>
                    <li><a href="#" aria-label="인스타그램">i</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
