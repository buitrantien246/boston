<?php
$h_section5 = get_field('h_section5', 'option');
$title = isset($h_section5['title']) && !empty($h_section5['title']) ? $h_section5['title'] : 'KHÓA HỌC ĐƯỢC THIẾT KẾ KHOA HỌC & CÓ TÍNH ỨNG DỤNG CAO';
$faq_list = isset($h_section5['faq_list']) && !empty($h_section5['faq_list']) ? $h_section5['faq_list'] : [
    [
        'title' => 'Với kết cấu bài học',
        'content' => 'Được chia nhỏ thành các học phần cụ thể'
    ],
    [
        'title' => 'Với các ví dụ & bài học cụ thể',
        'content' => 'Gắn liền với nhiều dữ kiện/số liệu và hiện thực tài chính thực tiễn, đời thường về tình hình kinh tế <br> được cập nhật thường xuyên'
    ],
    [
        'title' => 'Ngôn ngữ bài giảng',
        'content' => 'Dung dị theo lối popularization of knowledge (phổ cập hóa kiến thức), làm kiến thức tài chính <br> kinh tế chuyên sâu truyền tải trong khóa học trở nên đơn giản, dễ tiếp cận thẩm thấu cho cả <br> những học viên không có nền tảng kiến thức chuyên sâu về tài chính'
    ]
];
?>
<section class="h-section5 typography color-white">
    <div class="container">
        <div class="header-section color-white wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <h2 class="ic-title t3 f-medium text-uppercase">
                <?php echo esc_html($title); ?>
            </h2>
        </div>
        <div class="faqs">
            <?php foreach ($faq_list as $index => $faq) : ?>
                <div class="faq-item wow fadeInUp" data-wow-duration="1s" data-wow-delay="<?php echo ($index + 1) * 0.2; ?>s">
                    <h3 class="faq-title ic-title t3 f-medium d-flex align-center gap-8">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="25" viewBox="0 0 13 25" fill="none">
                            <path d="M0.5 0.22998L12.62 12.3501L0.5 24.4702V0.22998Z" fill="white" />
                        </svg>
                        <span class="txt"><?php echo esc_html($faq['title']); ?></span>
                    </h3>
                    <div class="faq-content ">
                        <?= wp_kses_post($faq['content']); ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>