<?php
$h_timeline = get_field('h_timeline', 'option');

$section_title = $h_timeline['section_title'] ?? 'Hành Trình Di Sản';

$background_image = !empty($h_timeline['background_image'])
    ? $h_timeline['background_image']['url']
    : '';

$timeline_items = $h_timeline['timeline_items'] ?? [];
?>

<section
    class="timeline-section"
    id="timeline-section"
    style="background-image: url('<?php echo esc_url($background_image); ?>');">

    <div class="timeline-section__overlay"></div>

    <div class="container">

        <div class="timeline-section__header">

            <h2 class="timeline-section__title">
                <?php echo esc_html($section_title); ?>
            </h2>

            <span class="timeline-section__divider"></span>

        </div>

        <?php if (!empty($timeline_items)) : ?>

            <div class="timeline">

                <div class="timeline__line"></div>

                <?php foreach ($timeline_items as $item) :

                    $year = $item['year'] ?? '';
                    $description = $item['description'] ?? '';
                    $position = $item['position'] ?? 'left';

                ?>

                    <div class="timeline__item timeline__item--<?php echo esc_attr($position); ?>">

                        <div class="timeline__content">

                            <h3 class="timeline__year">
                                <?php echo esc_html($year); ?>
                            </h3>

                            <div class="timeline__description">
                                <?php echo esc_html($description); ?>
                            </div>

                        </div>

                        <span class="timeline__dot"></span>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>

</section>