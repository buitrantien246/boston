<?php
$h_section3 = get_field('h_section3', 'option');
$title = isset($h_section3['title']) && !empty($h_section3['title']) ? $h_section3['title'] : 'HỌC VIÊN CHÚNG TÔI HIỆN ĐANG SINH SỐNG TẠI';
$subtitle = isset($h_section3['subtitle']) && !empty($h_section3['subtitle']) ? $h_section3['subtitle'] : 'Our students are currently lives in';
$image = isset($h_section3['image']) && !empty($h_section3['image']) ? wp_get_attachment_image($h_section3['image']['ID'], 'full') : '<img src="' . THEME_ASSETS . '/images/home/countries.png" alt="" loading="lazy" class="countries-image">';
?>
<section class="h-section3 typography">
    <div class="container">
        <div class="header-section d-flex align-center justify-between gap-16 color-white wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <h2 class="ic-title t3 f-medium color-white text-uppercase">
                <?php echo esc_html($title); ?>
            </h2>
            <span class="subtitle color-white b-md">
                <?php echo esc_html($subtitle); ?>
            </span>
        </div>
        <div class="group-countries d-flex flex-wrap align-center justify-center wow fadeInUp" data-wow-duration="1s" data-wow-delay=".6s">
            <?php echo $image; ?>
        </div>
    </div>
</section>