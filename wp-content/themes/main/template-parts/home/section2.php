<?php
$h_collection = get_field('h_collection', 'option');

$section_title = !empty($h_collection['section_title'])
    ? $h_collection['section_title']
    : 'Bộ Sưu Tập Di Sản';

$section_desc = !empty($h_collection['section_desc'])
    ? $h_collection['section_desc']
    : '';

$categories = !empty($h_collection['categories'])
    ? $h_collection['categories']
    : [];

$image_large = !empty($h_collection['image_large'])
    ? wp_get_attachment_image(
        $h_collection['image_large']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_top_right = !empty($h_collection['image_top_right'])
    ? wp_get_attachment_image(
        $h_collection['image_top_right']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_bottom_left = !empty($h_collection['image_bottom_left'])
    ? wp_get_attachment_image(
        $h_collection['image_bottom_left']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_bottom_right = !empty($h_collection['image_bottom_right'])
    ? wp_get_attachment_image(
        $h_collection['image_bottom_right']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';
?>

<?php
$h_collection = get_field('h_collection', 'option');

$section_title = !empty($h_collection['section_title'])
    ? $h_collection['section_title']
    : 'Bộ Sưu Tập Di Sản';

$section_desc = !empty($h_collection['section_desc'])
    ? $h_collection['section_desc']
    : '';

$categories = !empty($h_collection['categories'])
    ? $h_collection['categories']
    : [];

$image_large = !empty($h_collection['image_large'])
    ? wp_get_attachment_image(
        $h_collection['image_large']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_top_right = !empty($h_collection['image_top_right'])
    ? wp_get_attachment_image(
        $h_collection['image_top_right']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_bottom_left = !empty($h_collection['image_bottom_left'])
    ? wp_get_attachment_image(
        $h_collection['image_bottom_left']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';

$image_bottom_right = !empty($h_collection['image_bottom_right'])
    ? wp_get_attachment_image(
        $h_collection['image_bottom_right']['ID'],
        'full',
        false,
        ['class' => 'collection-gallery__image']
    )
    : '';
?>

<?php
$h_collection = get_field('h_collection', 'option');

$section_title = $h_collection['section_title'] ?? 'Bộ Sưu Tập Di Sản';
$section_desc  = $h_collection['section_desc'] ?? '';
$categories    = $h_collection['categories'] ?? [];

$image_large = !empty($h_collection['image_large'])
    ? wp_get_attachment_image($h_collection['image_large']['ID'], 'full', false, ['class' => 'collection-gallery__image'])
    : '';

$image_top_right = !empty($h_collection['image_top_right'])
    ? wp_get_attachment_image($h_collection['image_top_right']['ID'], 'full', false, ['class' => 'collection-gallery__image'])
    : '';

$image_bottom_left = !empty($h_collection['image_bottom_left'])
    ? wp_get_attachment_image($h_collection['image_bottom_left']['ID'], 'full', false, ['class' => 'collection-gallery__image'])
    : '';

$image_bottom_right = !empty($h_collection['image_bottom_right'])
    ? wp_get_attachment_image($h_collection['image_bottom_right']['ID'], 'full', false, ['class' => 'collection-gallery__image'])
    : '';
?>

<section class="collection-section" id="collection-section">
    <div class="container">

    <div class="collection-section__header">

        <div class="collection-section__content">

            <h2 class="collection-section__title">
                <?php echo esc_html($section_title); ?>
            </h2>

            <?php if ($section_desc) : ?>
                <div class="collection-section__description">
                    <?php echo esc_html($section_desc); ?>
                </div>
            <?php endif; ?>

        </div>

        <?php if (!empty($categories)) : ?>
            <div class="collection-section__tabs">

                <?php foreach ($categories as $index => $category) : ?>

                    <button
                        type="button"
                        class="collection-section__tab <?php echo ($index === 0) ? 'is-active' : ''; ?>">

                        <?php echo esc_html($category['category_name']); ?>

                    </button>

                <?php endforeach; ?>

            </div>
        <?php endif; ?>

    </div>

    <div class="collection-gallery">

        <div class="collection-gallery__large">
            <?php echo $image_large; ?>
        </div>

        <div class="collection-gallery__right">

            <div class="collection-gallery__top">
                <?php echo $image_top_right; ?>
            </div>

            <div class="collection-gallery__bottom">

                <div class="collection-gallery__bottom-left">
                    <?php echo $image_bottom_left; ?>
                </div>

                <div class="collection-gallery__bottom-right">
                    <?php echo $image_bottom_right; ?>
                </div>

            </div>

        </div>

    </div>

</div>

</section>
