<?php
$h_testimonials = get_field('h_testimonials', 'option');

$section_title = $h_testimonials['section_title'] ?? '';
$section_desc = $h_testimonials['section_desc'] ?? '';
$testimonials = $h_testimonials['testimonials'] ?? [];
?>

<section class="testimonial-section" id="testimonial-section">

    <div class="container">

        <div class="testimonial-section__header">

            <h2 class="testimonial-section__title">
                <?php echo esc_html($section_title); ?>
            </h2>

            <div class="testimonial-section__desc">
                <?php echo esc_html($section_desc); ?>
            </div>

        </div>

        <?php if (!empty($testimonials)) : ?>

            <div class="testimonial-grid">

                <?php foreach ($testimonials as $item) :

                    $avatar = !empty($item['avatar'])
                        ? wp_get_attachment_image(
                            $item['avatar']['ID'],
                            'thumbnail',
                            false,
                            ['class' => 'testimonial-card__avatar-image']
                        )
                        : '';

                    $name = $item['customer_name'] ?? '';
                    $info = $item['customer_info'] ?? '';
                    $content = $item['content'] ?? '';

                    $style = $item['card_style'] ?? 'light';

                    $bg = !empty($item['background_image'])
                        ? $item['background_image']['url']
                        : '';

                ?>

                    <article
                        class="testimonial-card testimonial-card--<?php echo esc_attr($style); ?>"
                        <?php if ($bg && $style === 'dark') : ?>
                            style="background-image:url('<?php echo esc_url($bg); ?>')"
                        <?php endif; ?>>

                        <div class="testimonial-card__overlay"></div>

                        <div class="testimonial-card__content">

                            <div class="testimonial-card__quote-mark">
                                ”
                            </div>

                            <div class="testimonial-card__text">
                                <?php echo esc_html($content); ?>
                            </div>

                            <div class="testimonial-card__footer">

                                <div class="testimonial-card__avatar">
                                    <?php echo $avatar; ?>
                                </div>

                                <div class="testimonial-card__meta">

                                    <div class="testimonial-card__name">
                                        <?php echo esc_html($name); ?>
                                    </div>

                                    <div class="testimonial-card__info">
                                        <?php echo esc_html($info); ?>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>