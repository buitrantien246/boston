<?php ?>

<div class="overlay"></div>

<div class="header-main d-flex align-center typography">
    <div class="container d-flex align-center justify-between gap-16">
        <a href="<?= home_url() ?>" class="logo d-flex flex-wrap align-center">
            <img width="122" height="83" src="<?= THEME_ASSETS . '/images/logo.png' ?>" alt="" loading="eager">
        </a>

        <nav class="header-nav">
            <button class="toggle-menu" aria-expanded="false" aria-controls="main-navigation">
                <span></span>
            </button>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'main-menu',
                'container' => false,
                'fallback_cb' => false,
                'menu_class' => 'main-menu d-flex align-center justify-between gap-24 text-uppercase',
                'depth' => 2,
            ));
            ?>
        </nav>
    </div>
</div>