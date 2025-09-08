<?php
$h_section4 = get_field('h_section4', 'option');
$title = isset($h_section4['title']) && !empty($h_section4['title']) ? $h_section4['title'] : 'GÓC KIẾN THỨC KINH TẾ TÀI CHÍNH ỨNG DỤNG CHUYÊN SÂU';
$list_courses = isset($h_section4['list_courses']) && !empty($h_section4['list_courses']) ? $h_section4['list_courses'] : [];
$video_id1 = 'wqGWW-t6QS8';
$embed_url1 = "https://www.youtube.com/embed/{$video_id1}?autoplay=1&mute=1&loop=1&playlist={$video_id1}&controls=1&showinfo=0&rel=0&modestbranding=1";
$video_id2 = 'OCCe7LzHPAw';
$embed_url2 = "https://www.youtube.com/embed/{$video_id2}?autoplay=1&mute=1&loop=1&playlist={$video_id2}&controls=1&showinfo=0&rel=0&modestbranding=1";
?>
<section class="h-section4 typography">
    <div class="container">
        <div class="header-section color-white wow fadeInUp" data-wow-duration="1s" data-wow-delay=".3s">
            <h2 class="ic-title t3 f-medium text-uppercase">
                <?= $title ?>
            </h2>
        </div>
        <div class="list-courses">
            <?php
            if (!empty($list_courses)) {
                foreach ($list_courses as $stt => $course) {
                    $tag = isset($course['tag']) ? $course['tag'] : '';
                    $course_title = isset($course['title']) ? $course['title'] : '';
                    $excerpt = isset($course['excerpt']) ? $course['excerpt'] : '';
                    $best_seller_label = isset($course['best_seller_label']) ? $course['best_seller_label'] : '';
                    $average_rating = isset($course['average_rating']) ? $course['average_rating'] : '5.0';
                    $rating_stars = isset($course['rating_stars']) ? $course['rating_stars'] : 5;
                    $total_ratings = isset($course['total_ratings']) ? $course['total_ratings'] : '';
                    $member_count = isset($course['member_count']) ? $course['member_count'] : '15.000 học viên';
                    $course_description = isset($course['description']) ? $course['description'] : '';
                    $video_id = isset($course['video_id']) ? $course['video_id'] : '';
                    $embed_url = "https://www.youtube.com/embed/{$video_id}?autoplay=1&mute=1&loop=1&playlist={$video_id}&controls=1&showinfo=0&rel=0&modestbranding=1";
                    $price = isset($course['price']) ? $course['price'] : '';
                    $old_price = isset($course['old_price']) ? $course['old_price'] : '';
                    $sale_off = isset($course['sale_off']) ? $course['sale_off'] : '';
                    $note = isset($course['note']) ? $course['note'] : 'Đăng ký ngay trước 24.06.2025 để được giảm giá lên đến 51%';
                    $course_link = isset($course['link']) && !empty($course['link']) ? $course['link'] : [
                        'url' => '#',
                        'title' => 'Đăng ký ngay'
                    ];
                    $includes_title = isset($course['includes_title']) ? $course['includes_title'] : 'Khóa học này bao gồm:';
                    $course_includes = isset($course['includes']) ? $course['includes'] : [];
            ?>
                    <div class="course-item d-flex flex-wrap justify-between" id="quy-luat-chu-ky-kinh-te">
                        <div class="course-description wow <?= $stt == 0 ? 'fadeInLeft' : 'fadeInRight' ?>" data-wow-duration="1s" data-wow-delay=".5s">
                            <div class="course-desc-header">
                                <?php if ($tag) : ?>
                                    <div class="tag-title center <?= $stt == 0 ? 'white' : '' ?>">
                                        <span class="ic-title t2 f-medium"><?= $tag ?></span>
                                    </div>
                                <?php endif; ?>
                                <h2 class="course-title ic-title t2 f-bold <?= $stt == 0 ? 'color-white' : '' ?> text-uppercase">
                                    <?= $course_title ?>
                                </h2>
                                <div class="course-excerpt <?= $stt == 0 ? 'color-white' : '' ?>">
                                    <?= $excerpt ?>
                                </div>
                                <div class="course-meta <?= $stt == 0 ? 'color-white' : '' ?> d-flex align-center gap-12">
                                    <?php if ($best_seller_label) : ?>
                                        <div class="course-label d-inline-flex align-center justify-center text-center">
                                            <?= $best_seller_label ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="course-rating d-flex align-center justify-between">
                                        <span class="average-rating">
                                            <?= $average_rating ?>
                                        </span>
                                        <div class="stars d-flex align-center gap-6 justify-center">
                                            <?php for ($i = 0; $i < $rating_stars; $i++) : ?>
                                                <span class="star d-flex align-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="none">
                                                        <path d="M4.41998 0.810059L5.38 3.78003H8.5L5.97998 5.61011L6.94 8.57007L4.41998 6.73999L1.90002 8.57007L2.87 5.61011L0.349976 3.78003H3.46002L4.41998 0.810059Z" fill="#F7931E" />
                                                    </svg>
                                                </span>
                                            <?php endfor; ?>
                                        </div>
                                        <div class="course-counting">
                                            <?= $total_ratings ?>
                                        </div>
                                    </div>
                                    <div class="course-member">
                                        <?= $member_count ?>
                                    </div>
                                </div>
                            </div>
                            <div class="box-content-description color-white">
                                <?php echo $course_description; ?>
                            </div>
                        </div>
                        <div class="course-summary wow <?= $stt == 0 ? 'fadeInRight' : 'fadeInLeft' ?>" data-wow-duration="1s" data-wow-delay=".8s">
                            <div class="course-preview">
                                <iframe
                                    src="<?php echo esc_url($embed_url); ?>"
                                    frameborder="0"
                                    allow="autoplay; fullscreen"
                                    allowfullscreen
                                    style="position: absolute; top: 0; left: 0; width: 100%;">
                                </iframe>
                            </div>
                            <div class="course-summary-content">
                                <div class="course-price d-flex align-baseline gap-10">
                                    <div class="current-price ic-title t3 f-bold">
                                        <?= $price ?>
                                    </div>
                                    <div class="old-price text-decoration-line-through">
                                        <?= $old_price ?>
                                    </div>
                                    <div class="percent-saleoff">
                                        <?= $sale_off ?>
                                    </div>
                                </div>
                                <div class="course-warning d-flex gap-4 align-baseline">
                                    <div class="icon d-flex align-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
                                            <path d="M10.5001 5.31002C10.4784 5.39121 10.4339 5.46449 10.3719 5.5212C10.3099 5.57791 10.2329 5.6155 10.1501 5.62984C10.0952 5.63828 10.0392 5.63521 9.98553 5.62081C9.9319 5.6064 9.88183 5.58115 9.83856 5.54635C9.79529 5.51154 9.75975 5.46796 9.73419 5.41866C9.70862 5.36936 9.69352 5.31539 9.69 5.25997C9.67999 5.15354 9.67999 5.04633 9.69 4.9399C9.68695 4.84133 9.72137 4.74532 9.78631 4.6711C9.85125 4.59688 9.94199 4.55007 10.0401 4.54C10.1355 4.53087 10.2312 4.55463 10.3112 4.60738C10.3913 4.66013 10.4508 4.73874 10.48 4.83004V4.88985L10.5001 5.31002Z" fill="#F7931E" />
                                            <path d="M8.25004 0.92013L8.53007 0.520228L8.59 0.44015C8.67 0.34015 8.76009 0.35015 8.80009 0.44015C8.84009 0.53015 8.88008 0.730325 8.92008 0.870325C9.00008 1.16033 9.08008 1.46021 9.17008 1.75021C9.26008 2.04021 9.17007 2.09032 8.91007 2.11032L7.65006 2.22018C7.65006 2.22018 7.65001 2.22018 7.60001 2.22018C7.55001 2.22018 7.46999 2.22013 7.44999 2.17013C7.43835 2.14507 7.43241 2.11793 7.43241 2.0903C7.43241 2.06266 7.43835 2.03528 7.44999 2.01022C7.53999 1.86022 7.65005 1.72026 7.76005 1.55026C7.56005 1.44026 7.36006 1.32018 7.15006 1.22018C6.1489 0.745014 5.00167 0.679843 3.95304 1.03829C2.90441 1.39674 2.03735 2.15054 1.53654 3.13912C1.03572 4.12771 0.940829 5.27277 1.27213 6.33029C1.60344 7.3878 2.33475 8.27413 3.3101 8.80026C3.72119 9.0307 4.16695 9.1928 4.63004 9.28024C4.68863 9.28228 4.74615 9.29683 4.79862 9.32296C4.85109 9.3491 4.89732 9.38607 4.93424 9.4316C4.97116 9.47714 4.99788 9.53014 5.01261 9.58688C5.02734 9.64362 5.02967 9.70296 5.01957 9.76071C5.00946 9.81845 4.98714 9.87323 4.95402 9.92159C4.92089 9.96996 4.87774 10.0107 4.82755 10.041C4.77736 10.0713 4.72135 10.0904 4.66312 10.0971C4.60489 10.1039 4.54583 10.0983 4.49003 10.0803C3.31097 9.86048 2.24801 9.22976 1.49003 8.30026C0.846324 7.50626 0.45718 6.53649 0.373328 5.51779C0.289477 4.49908 0.514849 3.47886 1.02006 2.5903C1.46482 1.78356 2.13093 1.12068 2.93998 0.68014C3.81531 0.186034 4.81777 -0.0366257 5.81998 0.0402472C6.66246 0.106471 7.47452 0.385206 8.18009 0.850306L8.25004 0.92013Z" fill="#F7931E" />
                                            <path d="M4.84993 3.76035V2.19028C4.84437 2.10433 4.87261 2.01959 4.92867 1.9542C4.98472 1.8888 5.06419 1.84808 5.14998 1.84043C5.19524 1.83472 5.24118 1.83864 5.28475 1.85215C5.32831 1.86565 5.36845 1.88825 5.40254 1.91855C5.43664 1.94886 5.46386 1.98624 5.48238 2.02793C5.5009 2.06961 5.51032 2.11464 5.50997 2.16025V5.00034C5.50739 5.03161 5.5147 5.06303 5.53084 5.08994C5.54699 5.11685 5.57113 5.1378 5.59993 5.15024L8.10994 6.44028C8.18641 6.46933 8.2503 6.52431 8.29048 6.59555C8.33067 6.6668 8.34459 6.74995 8.32991 6.83042C8.3196 6.87464 8.30028 6.91608 8.27315 6.95249C8.24602 6.9889 8.21174 7.01932 8.17232 7.04184C8.1329 7.06437 8.08929 7.0787 8.04415 7.08359C7.99901 7.08848 7.95332 7.08398 7.90999 7.07041C7.86769 7.05992 7.82723 7.04301 7.79 7.02036L4.9399 5.55039C4.91109 5.53794 4.88695 5.51675 4.87081 5.48984C4.85466 5.46293 4.84736 5.43152 4.84993 5.40024V3.76035Z" fill="#F7931E" />
                                            <path d="M9.15003 7.5C9.22464 7.5046 9.29677 7.52812 9.35975 7.56836C9.42274 7.6086 9.47449 7.66422 9.51002 7.72998C9.55174 7.7902 9.57411 7.8618 9.57411 7.93506C9.57411 8.00832 9.55174 8.07967 9.51002 8.13989C9.44121 8.24835 9.36074 8.349 9.27003 8.43994C9.20248 8.51549 9.10876 8.56266 9.00782 8.57178C8.90689 8.5809 8.8062 8.55123 8.72621 8.48901C8.64621 8.42679 8.5928 8.33665 8.57679 8.23657C8.56078 8.1365 8.58343 8.03402 8.64002 7.94995C8.71244 7.83245 8.79985 7.72481 8.90003 7.62988C8.97715 7.57551 9.06124 7.5319 9.15003 7.5Z" fill="#F7931E" />
                                            <path d="M6.95991 9.6502C6.96109 9.73803 6.93334 9.82385 6.88093 9.89434C6.82851 9.96482 6.75444 10.0162 6.66999 10.0403C6.55564 10.0741 6.43841 10.0975 6.31989 10.1104C6.21971 10.1224 6.11877 10.096 6.03718 10.0367C5.95558 9.97733 5.89941 9.88933 5.87995 9.79033C5.85553 9.69356 5.8702 9.591 5.92072 9.50493C5.97124 9.41886 6.05357 9.35623 6.14997 9.33037C6.26056 9.29316 6.37435 9.26629 6.48993 9.25029C6.548 9.23997 6.60769 9.24269 6.66462 9.25811C6.72155 9.27353 6.77436 9.30118 6.81928 9.33941C6.8642 9.37763 6.90006 9.42532 6.92438 9.47905C6.94871 9.53279 6.96082 9.59122 6.95991 9.6502Z" fill="#F7931E" />
                                            <path d="M10.28 6.55007C10.2543 6.72403 10.193 6.89083 10.1 7.04006C10.0456 7.10879 9.97014 7.15778 9.88523 7.17946C9.80032 7.20114 9.71065 7.19418 9.62998 7.15993C9.54465 7.12648 9.4738 7.06412 9.42991 6.98366C9.38602 6.9032 9.37192 6.80984 9.38999 6.71999C9.4216 6.58185 9.46857 6.44778 9.53001 6.32009C9.57057 6.24009 9.63749 6.17634 9.71946 6.13991C9.80143 6.10348 9.89339 6.09664 9.97996 6.12014C10.0723 6.14549 10.1529 6.20224 10.2077 6.28078C10.2625 6.35933 10.2881 6.45464 10.28 6.55007Z" fill="#F7931E" />
                                            <path d="M9.81011 4.07003C9.73821 4.06409 9.66958 4.0373 9.61272 3.99288C9.55587 3.94846 9.5132 3.88836 9.49004 3.82003C9.4397 3.71753 9.39951 3.61028 9.37005 3.49996C9.33763 3.40341 9.34326 3.29806 9.38579 3.20552C9.42833 3.11299 9.50454 3.04018 9.59893 3.00191C9.69331 2.96365 9.79876 2.96292 9.89373 2.99971C9.9887 3.03651 10.0661 3.10804 10.11 3.19991C10.1715 3.3276 10.2184 3.46192 10.2501 3.60006C10.2593 3.66132 10.2546 3.72374 10.2363 3.78292C10.2179 3.8421 10.1863 3.89637 10.144 3.94161C10.1016 3.98684 10.0496 4.02192 9.99175 4.04415C9.93391 4.06637 9.87185 4.07526 9.81011 4.07003Z" fill="#F7931E" />
                                            <path d="M7.99999 8.6001C8.08291 8.60254 8.16332 8.62944 8.23094 8.67749C8.29857 8.72554 8.3504 8.79261 8.37999 8.87012C8.41061 8.94727 8.41643 9.03192 8.39672 9.11255C8.37701 9.19318 8.33277 9.26574 8.27001 9.32007C8.16081 9.40182 8.04355 9.47215 7.92003 9.53003C7.82843 9.56915 7.72553 9.57278 7.63146 9.54004C7.53738 9.5073 7.45889 9.44057 7.41136 9.35303C7.36384 9.26549 7.3507 9.16338 7.3745 9.06665C7.39829 8.96993 7.45731 8.88558 7.54003 8.83008C7.62536 8.76631 7.71566 8.7093 7.81005 8.65991C7.87186 8.63539 7.9353 8.61553 7.99999 8.6001Z" fill="#F7931E" />
                                        </svg>
                                    </div>
                                    <div class="txt">
                                        <?= $note ?>
                                    </div>
                                </div>
                                <div class="course-button d-flex flex-wrap flex-column gap-8">
                                    <a href="<?= $course_link['url'] ?>" class="ic-button d-flex gap-10 align-center justify-center primary register-now">
                                        <span><?= $course_link['title'] ? $course_link['title'] : 'Đăng ký ngay' ?></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="7" viewBox="0 0 34 7" fill="none">
                                            <path d="M33.08 3.91992L30 0.850098V3.31006H0.469971V4.54004H30V7L33.08 3.91992Z" fill="currentColor" />
                                        </svg>
                                    </a>
                                </div>
                                <div class="course-listing">
                                    <h3 class="course-listing-title ic-title t5 f-semibold">
                                        <?= $includes_title ?>
                                    </h3>
                                    <?php if ($course_includes) :
                                        foreach ($course_includes as $include) :
                                            $include_text = isset($include['text']) ? $include['text'] : '';
                                            $icon = isset($include['icon']) ? $include['icon'] : '';
                                    ?>
                                            <div class="course-listing-item d-flex align-center gap-8">
                                                <?php if ($icon) : ?>
                                                    <span class="icon d-flex align-center justify-center">
                                                        <img src="<?= esc_url($icon['url']) ?>" alt="<?= esc_attr($icon['alt']) ?>" loading="lazy">
                                                    </span>
                                                <?php endif; ?>
                                                <p><?= esc_html($include_text) ?></p>
                                            </div>
                                    <?php endforeach;
                                    endif; ?>
                                </div>
                                <div class="course-actions b-md f-semibold d-flex align-center justify-between gap-12 flex-wrap">
                                    <div class="share">
                                        <?php get_template_part(
                                            'template-parts/copy',
                                            '',
                                            array(
                                                'label' => 'Chia sẻ',
                                                'link' => $course_link['url'],
                                            )
                                        ) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        $additional_info = $course['additional_info'];
                        if (!empty($additional_info['title']) && !empty($additional_info['image_1']) && !empty($additional_info['image_2']) && !empty($additional_info['label']) && !empty($additional_info['tool_1']) && !empty($additional_info['tool_2'])) :
                        ?>
                            <div class="course-addition">
                                <div class="tag-title">
                                    <span class="ic-title t4 f-semibold"><?= $additional_info['title'] ?></span>
                                </div>
                                <div class="wrap-tools d-flex flex-wrap justify-center gap-32">
                                    <div class="tool-item">
                                        <div class="tool-image d-flex flex-wrap justify-center">
                                            <?= wp_get_attachment_image($additional_info['image_1']['ID'], 'full') ?>
                                        </div>
                                        <div class="tool-label f-semibold color-yellow"><?= $additional_info['label'] ?></div>
                                        <div class="tool-title f-semibold color-primary"><?= $additional_info['tool_1'] ?></div>
                                    </div>
                                    <div class="tool-item">
                                        <div class="tool-image d-flex flex-wrap justify-center">
                                            <?= wp_get_attachment_image($additional_info['image_2']['ID'], 'full') ?>
                                        </div>
                                        <div class="tool-label f-semibold  color-yellow"><?= $additional_info['label'] ?></div>
                                        <div class="tool-title f-semibold color-primary"><?= $additional_info['tool_2'] ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
            <?php
                }
            } else {
                get_template_part('template-parts/courses-default');
            } ?>
        </div>
    </div>
</section>