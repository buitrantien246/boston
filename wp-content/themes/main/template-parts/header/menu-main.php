<?php
$login = get_field('login', 'option');
$register = get_field('register', 'option');
?>
<div class="overlay"></div>
<div class="sticky-header typography d-flex align-center justify-center gap-16">
    <a href="<?= isset($login['url']) ? $login['url'] : '' ?>" class="btn-register d-flex align-center justify-center"><?= isset($login['title']) ? $login['title'] : __('Đăng ký', 'icolor'); ?></a>
    <a href="<?= isset($register['url']) ? $register['url'] : '' ?>" class="btn-login d-flex align-center justify-center"><?= isset($register['title']) ? $register['title'] : __('Đăng nhập', 'icolor') ?></a>
</div>
<div class="header-main d-flex align-center typography">
    <div class="container d-flex align-center justify-between gap-16">
        <a href="<?= home_url() ?>" class="logo d-flex flex-wrap align-center">
            <img width="122" height="83" src="<?= THEME_ASSETS . '/images/logo.png' ?>" alt="" loading="eager">
        </a>
        <nav class="header-nav">
            <button class="toggle-menu">
                <span></span>
            </button>
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'main-menu',
                    'container' => false,
                    'fallback_cb' => false,
                    'menu_class' => 'main-menu d-flex align-center justify-between gap-24 text-uppercase',
                )
            );
            ?>
        </nav>
    </div>
</div>