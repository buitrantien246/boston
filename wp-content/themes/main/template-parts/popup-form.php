<div class="modal modal-form typography" id="modal-dang-ky-ngay">
    <div class="modal-dialog">
        <div class="modal__content">
            <div class="modal-header">
                <h2 class="modal-title ic-title t3 f-medium color-primary text-uppercase">Đăng ký nhận tư vấn</h2>
                <span class="btn-close d-flex align-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </span>
            </div>
            <div class="modal-body">
                <?php get_template_part('template-parts/forms/form', 'home'); ?>
            </div>
        </div>
    </div>
</div>
<script>
    jQuery(document).ready(function ($) {
        $('.btn-close').on('click', function () {
            $(this).parents('.modal').removeClass('is-active');
            $('body').removeClass('hidden');
        });
    });
</script>