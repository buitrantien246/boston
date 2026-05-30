<?php
$h_artist = get_field('h_artist', 'option');

$sub_title = $h_artist['sub_title'] ?? '';
$section_title = $h_artist['section_title'] ?? '';
$description = $h_artist['description'] ?? '';

$quote_text = $h_artist['quote_text'] ?? '';

$experience_number = $h_artist['experience_number'] ?? '';
$experience_label = $h_artist['experience_label'] ?? '';

$project_number = $h_artist['project_number'] ?? '';
$project_label = $h_artist['project_label'] ?? '';

$image = !empty($h_artist['main_image'])
    ? wp_get_attachment_image(
        $h_artist['main_image']['ID'],
        'full',
        false,
        ['class' => 'artist-section__image']
    )
    : '';
?>

<section class="artist-section" id="artist-section">
    <div class="container">

        <div class="artist-section__wrapper">

            <div class="artist-section__left">

                <div class="artist-section__image-wrap">

                    <?php echo $image; ?>

                    <?php if ($quote_text) : ?>
                        <div class="artist-section__quote">
                            <?php echo esc_html($quote_text); ?>
                        </div>
                    <?php endif; ?>

                </div>

            </div>

            <div class="artist-section__right">

                <?php if ($sub_title) : ?>
                    <div class="artist-section__subtitle">
                        <?php echo esc_html($sub_title); ?>
                    </div>
                <?php endif; ?>

                <h2 class="artist-section__title">
                    <?php echo nl2br(esc_html($section_title)); ?>
                </h2>

                <?php if ($description) : ?>
                    <div class="artist-section__description">
                        <?php echo esc_html($description); ?>
                    </div>
                <?php endif; ?>

                <div class="artist-section__stats">

                    <div class="artist-stat">

                        <div class="artist-stat__number">
                            <?php echo esc_html($experience_number); ?>
                        </div>

                        <div class="artist-stat__label">
                            <?php echo esc_html($experience_label); ?>
                        </div>

                    </div>

                    <div class="artist-stat artist-stat--border">

                        <div class="artist-stat__number">
                            <?php echo esc_html($project_number); ?>
                        </div>

                        <div class="artist-stat__label">
                            <?php echo esc_html($project_label); ?>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>