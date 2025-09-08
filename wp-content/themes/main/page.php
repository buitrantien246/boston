<?php
get_header();
?>
<div class="page-content">
    <div class="container">
        <div class="page-header">
            <h1 class="page-title ic-title t1 f-bold color-primary text-uppercase">
                <?php the_title() ?>
            </h1>
        </div>
        <div class="page-content-inner">
            <?php the_content(); ?>
        </div>
    </div>
</div>
<?php
get_footer();
