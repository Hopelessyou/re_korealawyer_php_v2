<?php
/**
 * Footer Component
 * 메인 푸터 컴포넌트
 */

class Footer {
    private $config;
    
    public function __construct($config = []) {
        $this->config = array_merge([
            'company_name' => '변호사닷컴.',
            'tagline' => '쉽고 빠른 무료법률상담',
            'company_info' => [
                'address' => '서울특별시 서초구 서초대로 270 서브빌딩 4층',
                'business_number' => '108-20-25341',
                'ceo' => '유철현',
                'phone' => '02) 537-6947',
                'fax' => '02) 6442-6246',
                'email' => 'info@korea-lawyer.com'
            ],
            'footer_links' => [
                'company' => '회사소개',
                'terms' => '이용약관',
                'privacy' => '개인정보처리방침',
                'copyright' => '저작권 정책',
                'legal' => '법적책임',
                'policy' => '운영정책'
            ],
            'social_links' => [
                'blog' => ['url' => '#', 'label' => '블로그'],
                'channel' => ['url' => '#', 'label' => '채널'],
                'kakao' => ['url' => '#', 'label' => '카카오'],
                'instagram' => ['url' => '#', 'label' => '인스타그램']
            ],
            'notices' => [
                ['title' => '[안내] 개인정보처리방침 개정(25년 5월 20일 적용) 사전 안내', 'date' => '2025-05-13'],
                ['title' => '[안내] 2025년 5월 고객센터 휴무일 안내', 'date' => '2025-04-28'],
                ['title' => '[안내] 개인정보처리방침 개정(25년 4월 29일 적용) 사전 안내', 'date' => '2025-04-22']
            ],
            'disclaimer' => '(주)변호사닷컴은 대한민국 법률시장의 정보비대칭 해소와 공정한 법률서비스 환경 조성을 목표로 플랫폼을 운영합니다. 변호사닷컴은 의뢰인 회원의 법률상담 내용 및 상담 여부, 법률사건 내용 및 수임 여부, 변호사 회원의 선택 등에 관여하지 않으며, 변호사 회원에게 제공하는 서비스의 내용과 질에 대해 어떠한 법적 책임도 부담하지 않습니다. 또한 회원 간 예약·결제 정보의 중개 시스템을 제공할 뿐, 통신판매중개업의 당사자가 아닙니다. 모든 법률상담은 각 변호사 회원이 직접 수행하며, 각 변호사 회원은 소속 법률사무소 또는 로펌에서 독립적으로 법률업무를 수행합니다. 변호사닷컴에 표시된 변호사 정보는 해당 변호사가 직접 제공한 것으로, 사전 서면 동의 없이 무단으로 복제, 편집, 전시, 전송, 배포, 판매, 방송, 공연 등으로 이용할 수 없습니다.'
        ], $config);
    }
    
    public function render() {
        ob_start();
        ?>
        <footer class="site-footer" role="contentinfo">
            <div class="footer-container">
                <?php $this->renderBottom(); ?>
                <?php $this->renderMainContent(); ?>
                <?php $this->renderDisclaimer(); ?>
            </div>
        </footer>
        <?php
        return ob_get_clean();
    }
    
    private function renderMainContent() {
        ?>
        <div class="footer-grid">
            <?php $this->renderLeftColumn(); ?>
            <?php $this->renderNoticeColumn(); ?>
        </div>
        <?php
    }
    
    private function renderLeftColumn() {
        ?>
        <section class="left-col" aria-label="링크 및 연락처">
            <?php $this->renderFooterLinks(); ?>
            <?php $this->renderContactInfo(); ?>
        </section>
        <?php
    }
    
    private function renderFooterLinks() {
        ?>
        <nav aria-label="푸터 링크">
            <ul class="foot-links">
                <?php foreach ($this->config['footer_links'] as $slug => $label): ?>
                    <li><a href="/<?php echo $slug; ?>"><?php echo htmlspecialchars($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php
    }
    
    private function renderContactInfo() {
        $info = $this->config['company_info'];
        ?>
        <div class="contact">
            <p><?php echo htmlspecialchars($info['address']); ?> 사업자등록번호 : <?php echo htmlspecialchars($info['business_number']); ?></p>
            <p>대표 : <?php echo htmlspecialchars($info['ceo']); ?>  전화 <?php echo htmlspecialchars($info['phone']); ?>  팩스 <?php echo htmlspecialchars($info['fax']); ?>  메일 <?php echo htmlspecialchars($info['email']); ?></p>
            <p><small>Copyright © <?php echo htmlspecialchars($this->config['company_name']); ?> Co.,Ltd. All rights reserved.</small></p>
        </div>
        <?php
    }
    
    private function renderNoticeColumn() {
        ?>
        <section class="notice" aria-label="공지사항">
            <h3>공지사항</h3>
            <ul class="notice-list">
                <?php foreach ($this->config['notices'] as $notice): ?>
                    <li>
                        <a href="#"><?php echo htmlspecialchars($notice['title']); ?></a>
                        <span class="date"><?php echo htmlspecialchars($notice['date']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
        <?php
    }
    
    private function renderDisclaimer() {
        ?>
        <div class="disclaimer">
            <p><?php echo htmlspecialchars($this->config['disclaimer']); ?></p>
        </div>
        <?php
    }
    
    private function renderBottom() {
        ?>
        <div class="footer-bottom">
            <?php $this->renderBrandFooter(); ?>
            <?php $this->renderSocialLinks(); ?>
        </div>
        <?php
    }
    
    private function renderBrandFooter() {
        ?>
        <div class="brand-footer" aria-label="브랜드">
            <small><?php echo htmlspecialchars($this->config['tagline']); ?></small>
            <strong><?php echo htmlspecialchars($this->config['company_name']); ?></strong>
        </div>
        <?php
    }
    
    private function renderSocialLinks() {
        ?>
        <ul class="social" aria-label="소셜 링크">
            <?php foreach ($this->config['social_links'] as $key => $social): ?>
                <li>
                    <a href="<?php echo htmlspecialchars($social['url']); ?>" 
                       aria-label="<?php echo htmlspecialchars($social['label']); ?>">
                        <?php echo $key; ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    }
}
