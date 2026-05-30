<?php
$h_services = get_field('h_services', 'option');

$section_title = !empty($h_services['section_title'])
    ? $h_services['section_title']
    : 'Dịch Vụ Chuyên Nghiệp';

$services = !empty($h_services['services'])
    ? $h_services['services']
    : [];
?>

<section class="services-section" id="services-section">
    <div class="container">

        <div class="services-section__heading">
            <h2 class="services-section__title">
                <?php echo esc_html($section_title); ?>
            </h2>

            <span class="services-section__divider"></span>
        </div>

        <?php if (!empty($services)) : ?>
            <div class="services-section__grid">

                <?php foreach ($services as $service) :

                    $icon = !empty($service['icon_'])
                        ? wp_get_attachment_image(
                            $service['icon_']['ID'],
                            'full',
                            false,
                            ['class' => 'services-card__icon-image']
                        )
                        : '';

                    $title = !empty($service['title'])
                        ? $service['title']
                        : '';

                    $description = !empty($service['description'])
                        ? $service['description']
                        : '';

                    $button_text = !empty($service['button_text'])
                        ? $service['button_text']
                        : 'Tìm hiểu thêm';

                    $button_link = !empty($service['button_link']['url'])
                        ? $service['button_link']['url']
                        : '#';
                ?>

                    <article class="services-card">

                        <?php if ($icon) : ?>
                            <div class="services-card__icon">
                                <?php echo $icon; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($title) : ?>
                            <h3 class="services-card__title">
                                <?php echo esc_html($title); ?>
                            </h3>
                        <?php endif; ?>

                        <?php if ($description) : ?>
                            <div class="services-card__description">
                                <?php echo wp_kses_post($description); ?>
                            </div>
                        <?php endif; ?>

                        <a href="<?php echo esc_url($button_link); ?>" class="services-card__link">
                            <?php echo esc_html($button_text); ?>
                            <span>→</span>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>
</section>