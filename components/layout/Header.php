<?php
/**
 * Header Component
 * 메인 헤더 컴포넌트
 */

class Header {
    private $config;
    
    public function __construct($config = []) {
        $this->config = array_merge([
            'show_search' => true,
            'show_user_menu' => true,
            'show_phone' => true,
            'phone_number' => '02-537-6902',
            'brand_text' => '변호사닷컴.',
            'tagline' => '쉽고 빠른 무료법률상담'
        ], $config);
    }
    
    public function render() {
        ob_start();
        ?>
        <header class="site-header" role="banner">
            <div class="header-container">
                <?php $this->renderBrand(); ?>
                <?php $this->renderNavigation(); ?>
                <?php $this->renderUtils(); ?>
            </div>
        </header>
        <?php
        return ob_get_clean();
    }
    
    private function renderBrand() {
        ?>
        <div class="brand">
            <div>
                <small><?php echo htmlspecialchars($this->config['tagline']); ?></small>
                <a href="/re_korealawyer_php_v2/" aria-label="<?php echo htmlspecialchars($this->config['brand_text']); ?> 홈">
                    <?php echo htmlspecialchars($this->config['brand_text']); ?>
                </a>
            </div>
        </div>
        <?php
    }
    
    private function renderNavigation() {
        $menuItems = [
            'qna' => '법률상담',
            'lawyers' => '변호사찾기',
            'lawfirms' => '로펌',
            'retain' => '단계별선임',
            'forms' => '법률문서 작성',
            'cases' => '해결사례',
            'wiki' => '위키',
            'community' => '커뮤니티'
        ];
        ?>
        <nav aria-label="주요">
            <ul class="menu">
                <?php foreach ($menuItems as $slug => $label): ?>
                    <li><a href="/re_korealawyer_php_v2/<?php echo $slug; ?>/"><?php echo htmlspecialchars($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
        </nav>
        <?php
    }
    
    private function renderUtils() {
        ?>
        <div class="utils" aria-label="사용자 도구">
            <?php if ($this->config['show_search']): ?>
                <?php $this->renderSearchButton(); ?>
            <?php endif; ?>
            
            <?php if ($this->config['show_user_menu']): ?>
                <?php $this->renderUserMenu(); ?>
            <?php endif; ?>
            
            <?php if ($this->config['show_phone']): ?>
                <?php $this->renderPhoneButton(); ?>
            <?php endif; ?>
        </div>
        <?php
    }
    
    private function renderSearchButton() {
        ?>
        <a class="util-btn" href="/re_korealawyer_php_v2/search" aria-label="검색">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path fill="currentColor" d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 10-.71.71l.27.28v.79L20 21.5 21.5 20l-6-6zm-6 0A4.5 4.5 0 1114 9.5 4.5 4.5 0 019.5 14z"/>
            </svg>
            <span class="util-label">검색</span>
        </a>
        <?php
    }
    
    private function renderUserMenu() {
        if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
            ?>
            <a class="util-btn" href="#" aria-label="내 정보">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M12 12a5 5 0 10-5-5 5 5 0 005 5zm0 2c-4.33 0-8 2.17-8 5v1h16v-1c0-2.83-3.67-5-8-5z"/>
                </svg>
                <span class="util-label"><?php echo htmlspecialchars($_SESSION['user_name'] ?? '사용자'); ?></span>
            </a>
            <?php
        } else {
            ?>
            <a class="util-btn" href="/re_korealawyer_php_v2/login" aria-label="로그인">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="currentColor" d="M12 12a5 5 0 10-5-5 5 5 0 005 5zm0 2c-4.33 0-8 2.17-8 5v1h16v-1c0-2.83-3.67-5-8-5z"/>
                </svg>
                <span class="util-label">로그인</span>
            </a>
            <?php
        }
    }
    
    private function renderPhoneButton() {
        ?>
        <a class="cta-call" href="tel:<?php echo str_replace('-', '', $this->config['phone_number']); ?>" 
           aria-label="전화 <?php echo htmlspecialchars($this->config['phone_number']); ?>">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.02-.24 11.36 11.36 0 003.56.57 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h2.5a1 1 0 011 1 11.36 11.36 0 00.57 3.56 1 1 0 01-.24 1.02l-2.21 2.21z" fill="currentColor"/>
            </svg>
            <span><?php echo htmlspecialchars($this->config['phone_number']); ?></span>
        </a>
        <?php
    }
}
