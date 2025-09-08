<?php 
$h_section2 = get_field('h_section2', 'option');
$title = isset($h_section2['title']) && !empty($h_section2['title']) ? $h_section2['title'] : 'Về chúng tôi';
$subtitle = isset($h_section2['subtitle']) && !empty($h_section2['subtitle']) ? $h_section2['subtitle'] : 'About us';
$description_content = isset($h_section2['description_content']) && !empty($h_section2['description_content']) ? $h_section2['description_content'] : '<p>The having là kênh chia sẻ về kinh tế - tài chính ứng dụng, chuyên sâu về các nội dung: Quy luật chu kỳ kinh tế, Quản trị tài chính cá nhân, Quản lý tín dụng cá nhân thông thái, quản trị mục tiêu; cung cấp góc thông tin ĐẦY ĐỦ, CẬP NHẬT & TÍNH ỨNG DỤNG THỰC TIỄN CAO.</p>
<p>Được thành lập từ 2023, qua hơn 2 năm hoạt động, theHaving đã đạt đến một con số vô cùng ấn tượng với tổng hơn 1000 học viên trên khắp các tỉnh thành tại Việt Nam cùng nhiều quốc gia khác trên thế giới; cùng trải nghiệm với chúng tôi gần 2000 giờ giảng dạy, chia sẻ và tư vấn chuyên sâu.</p>
<p>Sứ mệnh của chúng tôi là giúp các thành viên/học viên trong cộng đồng có thể thấu hiểu được những quy luật kinh tế từ vi mô đến vĩ mô, từ đó tạo lập nên những công cụ, những phương tiện hữu hiệu ứng dụng vào thực tiễn để chuyển hóa hiện thực tài chính của bản thân và gia đình trong chu kỳ kinh tế mới.</p>
<img width="984" height="580" src="'. THEME_ASSETS . '/images/home/about-us.png" alt="" loading="lazy">';
$data_title = isset($h_section2['data_title']) && !empty($h_section2['data_title']) ? $h_section2['data_title'] : 'SỐ LIỆU THỰC TẾ';
$data_subtitle = isset($h_section2['data_subtitle']) && !empty($h_section2['data_subtitle']) ? $h_section2['data_subtitle'] : 'Actual data';
$data = isset($h_section2['data']) && !empty($h_section2['data']) ? $h_section2['data'] : [
    ['number' => '1000', 'text' => 'Học viên'],
    ['number' => '2', 'text' => 'Năm'],
    ['number' => '2000', 'text' => 'Giờ Training <br> chuyên sâu']
];
?>
<section class="h-section2 typography" id="ve-chung-toi">
    <div class="container">
        <div class="header-section d-flex align-center justify-between gap-16 color-primary wow fadeInUp" data-wow-duration="1s" data-wow-delay=".8s">
            <h2 class="entry-title ic-title t3 f-medium color-primary text-uppercase">
                <?php echo $title; ?>
            </h2>
            <span class="subtitle color-primary b-md">
                <?php echo $subtitle; ?>
            </span>
        </div>
        <div class="content-description color-primary wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <?php echo $description_content; ?>            
        </div>
        <div class="header-section d-flex align-center justify-between gap-16 color-primary wow fadeInUp" data-wow-duration="1s" data-wow-delay=".5s">
            <h3 class="entry-title ic-title t3 f-medium color-primary text-uppercase">
                <?php echo $data_title; ?>
            </h3>
            <span class="subtitle color-primary b-md">
                <?php echo $data_subtitle; ?>
            </span>
        </div>
        <div class="list-data d-flex justify-between gap-32">
            <?php foreach ($data as $item) : ?>
                <div class="item-data d-flex flex-column justify-center wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
                    <span class="number f-bold text-center"><span class="number" data-count="<?php echo esc_attr($item['number']); ?>">0</span><?php echo isset($item['suffix']) ? $item['suffix'] : ''; ?></span>
                    <span class="text ic-title t1"><?php echo $item['text']; ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<script>
    jQuery(function($) {
        function animateNumber($el) {
            const countTo = $el.data('count');
            $({
                countNum: 0
            }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $el.text(Math.floor(this.countNum));
                },
                complete: function() {
                    $el.text(this.countNum);
                }
            });
        }

        $('.item-data.wow').each(function() {
            const $wowBlock = $(this);

            $wowBlock.one('animationstart', function() {
                $wowBlock.find('.number[data-count]').each(function() {
                    const $number = $(this);
                    if (!$number.hasClass('counted')) {
                        animateNumber($number);
                        $number.addClass('counted');
                    }
                });
            });
        });
    });
</script>