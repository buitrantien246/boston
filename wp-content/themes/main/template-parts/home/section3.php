<?php
$h_about = get_field('h_about', 'option');

$main_image = !empty($h_about['main_image'])
    ? wp_get_attachment_image(
        $h_about['main_image']['ID'],
        'full',
        false,
        ['class' => 'about-section__image']
    )
    : '';

$experience_number = $h_about['experience_number'] ?? '15+';
$experience_text   = $h_about['experience_text'] ?? 'NĂM KINH NGHIỆM';

$section_title = $h_about['section_title'] ?? 'Tâm Huyết Từ Những Người Nghệ Nhân';
$section_desc  = $h_about['section_desc'] ?? '';

$feature_1_title = $h_about['feature_1_title'] ?? '';
$feature_1_desc  = $h_about['feature_1_desc'] ?? '';

$feature_2_title = $h_about['feature_2_title'] ?? '';
$feature_2_desc  = $h_about['feature_2_desc'] ?? '';

$quote_text = $h_about['quote_text'] ?? '';
?>

<section class="about-section" id="about-section">
    <div class="container">

        <div class="about-section__wrapper">

            <div class="about-section__left">

                <div class="about-section__image-wrap">

                    <?php echo $main_image; ?>

                    <div class="about-section__experience">

                        <div class="about-section__experience-number">
                            <?php echo esc_html($experience_number); ?>
                        </div>

                        <div class="about-section__experience-text">
                            <?php echo esc_html($experience_text); ?>
                        </div>

                    </div>

                </div>

            </div>

            <div class="about-section__right">

                <h2 class="about-section__title">
                    <?php echo esc_html($section_title); ?>
                </h2>

                <?php if ($section_desc) : ?>
                    <div class="about-section__description">
                        <?php echo esc_html($section_desc); ?>
                    </div>
                <?php endif; ?>

                <div class="about-section__features">

                    <div class="about-feature">

                        <h3 class="about-feature__title">
                            <?php echo esc_html($feature_1_title); ?>
                        </h3>

                        <div class="about-feature__desc">
                            <?php echo esc_html($feature_1_desc); ?>
                        </div>

                    </div>

                    <div class="about-feature">

                        <h3 class="about-feature__title">
                            <?php echo esc_html($feature_2_title); ?>
                        </h3>

                        <div class="about-feature__desc">
                            <?php echo esc_html($feature_2_desc); ?>
                        </div>

                    </div>

                </div>

                <?php if ($quote_text) : ?>
                    <blockquote class="about-section__quote">
                        <?php echo esc_html($quote_text); ?>
                    </blockquote>
                <?php endif; ?>

            </div>

        </div>

    </div>
</section>