<?php
$h_section1 = get_field('h_section1', 'option');
$image = isset($h_section1['image']) && !empty($h_section1['image']) ? wp_get_attachment_image($h_section1['image']['ID'], 'full') : '<img width="490" height="46" src="' . THEME_ASSETS . '/images/the-having.png" alt="">';
$video_id = isset($h_section1['video_id']) && !empty($h_section1['video_id']) ? $h_section1['video_id'] : 'D6ZwZCRGZvM'; // Default video ID if not set
$embed_url = "https://www.youtube.com/embed/{$video_id}?autoplay=1&mute=1&loop=1&playlist={$video_id}&controls=0&showinfo=0&rel=0&modestbranding=1";
$content = isset($h_section1['content']) && !empty($h_section1['content']) ? $h_section1['content'] : '<h2 class="ic-title t1 f-semibold">Kinh tế & Tài Chính</h2>
                <h2 class="ic-title t1 f-semibold">Chu kỳ kinh tế</h2>
                <h2 class="ic-title t1 f-semibold">Master Tài chính cá nhân</h2>
                <h2 class="ic-title t1 f-semibold">Quản lý tín dụng cá nhân <br> thông thái</h2>';
?>
<section class="h-section1 typography">
    <div class="video-background">
        <iframe
            src="<?php echo esc_url($embed_url); ?>"
            frameborder="0"
            allow="autoplay; fullscreen"
            allowfullscreen
            style="position: absolute; top: 0; left: 0; width: 100%; pointer-events: none;">
        </iframe>
    </div>
    <div class="mask-content color-white">
        <div class="container">
            <div class="logo wow fadeInUp" data-wow-duration="1s" data-wow-delay=".8s"> 
                <?php echo $image; ?>
            </div>
            <div class="caption wow fadeInUp" data-wow-duration="1s" data-wow-delay="1s">
                <?= $content; ?>
            </div>
        </div>
    </div>
</section>