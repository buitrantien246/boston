<?php
$h_section6 = get_field('h_section6', 'option');
$review_title = isset($h_section6['review_title']) && !empty($h_section6['review_title']) ? $h_section6['review_title'] : 'CẢM NHẬN CỦA HỌC VIÊN VỀ KHÓA HỌC MASTER TÀI CHÍNH CÁ NHÂN';
$review_list = isset($h_section6['review_list']) && !empty($h_section6['review_list']) ? $h_section6['review_list'] : [
    [
        'name' => 'Anh DƯƠNG VĂN CHUYÊN',
        'position' => 'Đang công tác tại Tổng Công Ty Bảo Hiểm PVI - Tp. HCM',
        'description' => 'Trước đây, khi chưa tham gia các khóa học Chu Kỳ Kinh Tế, Master Tài Chính Cá Nhân & Khóa học làm chủ thị trường tiền số thì đối với tôi tài chính của bản thân là chuyện may rủi. Nhưng sau khi trải nghiệm trong các khóa học này của The Having, thì tôi càng thấu suốt hơn các Quan niệm chuẩn, góc thông tin đúng đắn về Tài chính cũng như cách thức để làm sao quản lý tài chính cá nhân của mình được hiệu quả hơn rất nhiều.',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-1.webp']
    ],
    [
        'name' => 'Chị CAO THI LAN HƯƠNG',
        'position' => 'Chủ Doanh Nghiệp Xuất Nhập Khẩu tại Tp.HCM',
        'description' => 'Các khóa học của The Having không chỉ cung cấp kiến thức bổ ích, thực tiễn về tài chính mà còn giúp có được nội tâm đủ đầy, năng lượng tích cực với hiện thực vật chất và tài chính của bản thân rất nhiều. Điều này có nghĩa là, giờ đây nhờ kiến thức của các khóa học Quy Luật Chu Kỳ Kinh Tế, Master Tài Chính Cá Nhân của The Having khi nhắc đến tiền hay tài chính không còn cần lo lắng, hay phiền lòng thay vào đó là giác lạc quan, tự tin vì rõ đường đi nước bước và nắm trong tay công cụ quản lý tài chính đắc lực rồi.',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-2.webp']
    ],
    [
        'name' => 'Chị HUỲNH THI MINH TÚ',
        'position' => 'Đang sinh sống & công tác tai Đài Loan',
        'description' => 'Mặc dù trước đây tôi đã từng làm trong ngành tài chính, nhưng bản thân mình chưa hiếu rõ về việc làm thế nào để quản lý tài chính cá nhân nên đã từng phải trải qua nhiều bài học mất mát về tài chính. Mãi đến khi được tham gia buổi chia sẻ về Quy luật Chu kỳ kinh tế và Master tài chính cá nhân qua các khóa học của The Having, tôi đã hiểu và biết cách thức giúp quản lý tài chính để có thể đơn giản đạt tự do tài chính ở các cấp độ đầu tiên ngay sau khi học xong. Hiện giờ, tôi đang trên bước được hoàn thiện các kỹ năng quản lý tài chính cá nhân để hoàn thành tiến trình chuyển hóa hiện thực tài chính này của bản thân mà tôi đã đặt ra mục tiêu.',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-3.webp']
    ],
    [
        'name' => 'Anh PHẠM VĂN sds',
        'position' => 'Đang sinh sống & công tác tại Hàn Quốc',
        'description' => 'Từ khi tham gia cộng đồng the Having_ Hiện thực đủ đầy, tôi đã nhận ra được rất nhiều giá trị: từ các kiến thức về Chu Kỳ Kinh Tế, cách thức Quản trị tài chính cá nhân & cả kỹ năng làm chủ thị trường tiền số. Đây đều là những kiến thức, tư duy và kỹ năng về tài chính đã giúp tôi rất nhiều trong quá trình bội tăng tài sản Và chuyển hóa hiện thực tài chính trong chu kỳ kinh tế mới.',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-4.webp']
    ],
    [
        'name' => 'Anh HUỲNH NGỌC PHƯƠNG',
        'position' => 'Giám đốc chi nhánh Dĩ An - Công ty Cổ Phần Tập Đoàn Nam Dương',
        'description' => 'Sau khi tham gia các khóa học của the Having thì tôi nhận thấy rất rõ tầm quan trọng của sự gắn kết của năng lượng, kiến thức và tâm thái trong tài chính. Kiến thức chuẩn và vững về tài chính sẽ củng cố cho năng lượng và tâm thái tốt về tài chính; có năng lượng và tâm thái tốt rồi thì mọi sự hanh thông. Và năng lượng đủ đầy này tôi đã được nhận trong lớp Master tài chính cá nhân và lớp làm chủ thị trường tiền số- nơi mà giúp tôi nắm bắt được cách thức lựa chọn thị trường đầu tư và tài sản rất bài bản, khoa học và đúng thời điểm. ',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-5.webp']
    ],
    [
        'name' => 'Anh Tạ Văn Đức',
        'position' => 'Đang sinh sống & công tác tại Lâm Đồng',
        'description' => 'Sau khi tham gia khóa học MASTER tài chính cá nhân, tôi đã nhận ra từ trước tới giờ tôi chưa hiểu rõ cấu trúc tài chính cá nhân của mình, cũng như không biết rõ đặc tính của từng loại tài sản mà mình sở hữu để phân bổ hợp lý. Khi hoàn thành khóa học, tôi đã hiểu được tất cả những điều này và giờ có cảm giác mình rất tự tin và an tâm để quản lý, luân chuyển tài chính và tài sản của bản thân và gia đình, vì đã có đủ kiến thức, kỹ năng và công cụ. Đồng thời, đầy tin tưởng về việc chuyển hóa hiện thực tài chính trong tương lai.',
        'avatar' => ['url' => THEME_ASSETS . '/images/home/customer-6.webp']
    ]

];

$aff_title = isset($h_section6['aff_title']) && !empty($h_section6['aff_title']) ? $h_section6['aff_title'] : 'AFFILIATE MARKETING';
$video_id = isset($h_section6['video_id']) && !empty($h_section6['video_id']) ? $h_section6['video_id'] : 'PY_munIByH8';
$embed_url = "https://www.youtube.com/embed/{$video_id}?autoplay=1&mute=1&loop=1&playlist={$video_id}&controls=1&showinfo=0&rel=0&modestbranding=1";
$link_learn_more = isset($h_section6['link_learn_more']) && !empty($h_section6['link_learn_more']) ? $h_section6['link_learn_more'] : [
    'url' => '#',
    'title' => 'TÌM HIỂU THÊM'
];
$aff_subtitle = isset($h_section6['aff_subtitle']) && !empty($h_section6['aff_subtitle']) ? $h_section6['aff_subtitle'] : 'CHƯƠNG TRÌNH TRỞ THÀNH NHÀ QUẢN GIA - GIEO HẠT MẦM TRI THỨC THỊNH VƯỢNG';
$content_aff = isset($h_section6['content_aff']) && !empty($h_section6['content_aff']) ? $h_section6['content_aff'] : '<ul>
    <li>Là cánh tay nối dài giúp bạn tiếp cận kiến thức, tri thức, kỹ năng TÀI CHÍNH - KINH TẾ có giá trị</li>
    <li>Tự hào khẳng định rằng khi bạn quảng bá các chương trình của The Having, việc quảng bá của bạn càng ngày càng được bội tăng về "GIÁ TRỊ" theo thời gian; bởi các chương trình của chúng tôi luôn được cập nhật tăng tiến thường xuyên về nội dung và chất lượng</li>
    <li>Hoa hồng tri ân hấp dẫn, cơ chế trả hoa hồng minh bạch, tự động ghi nhận bằng hệ thống, tuân thủ luật hiện hành</li>
    <li>Đặc biệt có chế độ HOA HỒNG AFFILIATE TRỌN ĐỜI, giúp tạo ra nguồn thu nhập THỤ ĐỘNG linh hoạt KHÔNG GIỚI HẠN</li>
    <li>Hãy cùng chúng tôi, trao giá trị, tri thức HỮU ÍCH, CÓ TÍNH ỨNG DỤNG CAO, CHẤT LƯỢNG về KINH TẾ - TÀI CHÍNH, giúp nhiều nhân duyên kiến tạo hiện thực tài chính tốt đẹp bằng cách nhấn vào đường link đăng ký sau để đơn giản trở thành nhà Quảng bá của chúng tôi.</li>
</ul>';
?>
<section class="h-section6 typography color-primary" id="tin-tuc">
    <div class="container">
        <div class="section-reviews">
            <div class="header-section color-primary wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                <h2 class="ic-title t3 f-medium text-uppercase">
                    <?php echo esc_html($review_title); ?>
                </h2>
            </div>
            <div class="swiper swiper-reviews wow fadeInUp" data-wow-duration="1s" data-wow-delay=".5s">
                <div class="swiper-wrapper">
                    <?php
                    foreach ($review_list as $review) : ?>
                        <div class="swiper-slide">
                            <div class="review-item d-flex align-start">
                                <div class="review-avatar d-flex align-center justify-center flex-wrap">
                                    <img width="122" height="122" src="<?php echo esc_url($review['avatar']['url']); ?>" alt="" loading="lazy">
                                </div>
                                <div class="review-content">
                                    <div class="review-name f-bold"><?php echo esc_html($review['name']); ?></div>
                                    <div class="review-position"><?php echo esc_html($review['position']); ?></div>
                                    <div class="review-description"><?php echo wp_kses_post($review['description']); ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-navigation d-flex align-center justify-center gap-16">
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next"></div>
                </div>
            </div>
        </div>
        <div class="section-aff" id="affiliate-marketing">
            <div class="header-section color-primary wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                <h3 class="ic-title t3 text-uppercase f-medium">
                    <?php echo esc_html($aff_title); ?>
                </h3>
            </div>
            <div class="wrap-content-aff d-flex flex-wrap justify-between gap-24">
                <div class="content-aff-left wow fadeInLeft" data-wow-duration="1s" data-wow-delay=".5s">
                    <div class="video-wrapper">
                        <iframe
                            src="<?php echo esc_url($embed_url); ?>"
                            frameborder="0"
                            allow="autoplay; fullscreen"
                            allowfullscreen
                            style="position: absolute; top: 0; left: 0; width: 100%;">
                        </iframe>
                    </div>
                    <div class="wrap-buttons d-flex flex-wrap flex-column gap-24">
                        <a href="#dang-ky-ngay" data-modal="dang-ky-ngay" modal-button class="ic-button d-flex gap-10 align-center justify-center yellow register-now">
                            <span>ĐĂNG KÝ NGAY</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="7" viewBox="0 0 34 7" fill="none">
                                <path d="M33.08 3.91992L30 0.850098V3.31006H0.469971V4.54004H30V7L33.08 3.91992Z" fill="currentColor" />
                            </svg>
                        </a>
                        <a href="<?= $link_learn_more['url'] ?>" class="ic-button d-flex gap-10 align-center justify-center secondary see-more">
                            <span><?= $link_learn_more['title'] ?></span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="7" viewBox="0 0 34 7" fill="none">
                                <path d="M33.08 3.91992L30 0.850098V3.31006H0.469971V4.54004H30V7L33.08 3.91992Z" fill="currentColor" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="content-aff-right wow fadeInRight" data-wow-duration="1s" data-wow-delay=".8s">
                    <div class="tag-title color-white f-bold">
                        <span><?= $aff_subtitle ?></span>
                    </div>
                    <div class="description-aff color-primary">
                        <?php echo wp_kses_post($content_aff); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/popup-form'); ?>
<script>
    jQuery(document).ready(function($) {
        new Swiper('.swiper-reviews', {
            slidesPerView: 2,
            spaceBetween: 16,
            navigation: {
                nextEl: '.swiper-reviews .swiper-button-next',
                prevEl: '.swiper-reviews .swiper-button-prev',
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            speed: 1200,
            loop: true,
            breakpoints: {
                0: {
                    slidesPerView: 1,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 24,
                },
                1024: {
                    slidesPerView: 2,
                    spaceBetween: 32,
                },
            },
            // custom pagination number
            pagination: {
                el: '.swiper-reviews .swiper-pagination',
                clickable: true,
                renderBullet: function(index, className) {
                    return '<span class="' + className + '">' + (index + 1) + '</span>';
                },
            },
        });

        // Handle modal button click
        $(document).on('click', '[data-modal]', function(e) {
            e.preventDefault();
            var modalId = $(this).data('modal');
            $('#modal-' + modalId).addClass('is-active');
            $('body').addClass('hidden');
        });
    });
</script>