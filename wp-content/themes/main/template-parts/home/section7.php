<?php
$h_contact = get_field('h_contact', 'option');

$section_title = $h_contact['section_title'] ?? '';

$address_title = $h_contact['address_title'] ?? '';
$address_content = $h_contact['address_content'] ?? '';

$phone_title = $h_contact['phone_title'] ?? '';
$phone_content = $h_contact['phone_content'] ?? '';

$email_title = $h_contact['email_title'] ?? '';
$email_content = $h_contact['email_content'] ?? '';

$map_link = $h_contact['map_link'] ?? '';

$map_image = !empty($h_contact['map_image'])
    ? wp_get_attachment_image(
        $h_contact['map_image']['ID'],
        'full',
        false,
        ['class' => 'contact-section__map-image']
    )
    : '';
?>

<section class="contact-section" id="contact-section">
    <div class="container">

        <div class="contact-section__wrapper">

            <div class="contact-section__info">

                <h2 class="contact-section__title">
                    <?php echo nl2br(esc_html($section_title)); ?>
                </h2>

<div class="contact-section__items">

    <div class="contact-item">

        <div class="contact-item__icon">
            <i class="fa-light fa-location-dot"></i>
        </div>

        <div class="contact-item__body">

            <div class="contact-item__title">
                <?php echo esc_html($address_title); ?>
            </div>

            <div class="contact-item__content">
                <?php echo nl2br(esc_html($address_content)); ?>
            </div>

        </div>

    </div>

    <div class="contact-item">

        <div class="contact-item__icon">
            <i class="fa-light fa-phone"></i>
        </div>

        <div class="contact-item__body">

            <div class="contact-item__title">
                <?php echo esc_html($phone_title); ?>
            </div>

            <div class="contact-item__content">
                <?php echo nl2br(esc_html($phone_content)); ?>
            </div>

        </div>

    </div>

    <div class="contact-item">

        <div class="contact-item__icon">
            <i class="fa-light fa-envelope"></i>
        </div>

        <div class="contact-item__body">

            <div class="contact-item__title">
                <?php echo esc_html($email_title); ?>
            </div>

            <div class="contact-item__content">
                <?php echo esc_html($email_content); ?>
            </div>

        </div>

    </div>

</div>

                <?php if ($map_image) : ?>

                    <a
                        href="<?php echo esc_url($map_link); ?>"
                        target="_blank"
                        class="contact-section__map">

                        <?php echo $map_image; ?>

                    </a>

                <?php endif; ?>

            </div>

            <div class="contact-section__form">

                <form
    class="contact-form"
    id="contact-form">

    <?php FormCommon::security(); ?>

    <?php if (defined('SITE_KEY') && SITE_KEY) : ?>
        <input
            type="hidden"
            id="g-recaptcha-response"
            name="g-recaptcha-response"
            value="">
    <?php endif; ?>

    <div class="form-group">
        <label>Họ và tên của bạn</label>

        <input
            type="text"
            id="fullname"
            name="fullname">
    </div>

    <div class="form-group">
        <label>Số điện thoại</label>

        <input
            type="text"
            id="phone"
            name="phone">
    </div>

    <div class="form-group">
        <label>Dịch vụ quan tâm</label>

        <select
            id="service"
            name="service">

            <option value="">
                Chọn dịch vụ
            </option>

            <option value="Thiết kế sân vườn">
                Thiết kế sân vườn
            </option>

            <option value="Chăm sóc bảo dưỡng">
                Chăm sóc bảo dưỡng
            </option>

            <option value="Cung cấp cây cảnh nghệ thuật">
                Cung cấp cây cảnh nghệ thuật
            </option>

        </select>
    </div>

    <div class="form-group">
        <label>Lời nhắn cho chúng tôi</label>

        <textarea
            id="message"
            name="message"></textarea>
    </div>

    <button
        class="form-submit"
        type="submit">

        Gửi thông tin tư vấn

    </button>

    <div class="form-response"></div>

</form>

            </div>

        </div>

    </div>
</section>

<script>

jQuery(document).ready(function($){

    $('#contact-form').on('submit', function(e){

        e.preventDefault();

        const token = $('#contact_nonce').val();

        const formData = new FormData(this);

        formData.append(
            'action',
            'formCommonAjax'
        );

        formData.append(
            'nonce',
            token
        );

        formData.append(
            'postTitle',
            'fullname'
        );

        formData.append(
            'postType',
            'register'
        );

        $.ajax({

            type: 'POST',

            url: obj.AJAX_URL,

            data: formData,

            processData: false,

            contentType: false,

            beforeSend: function(){

                $('.form-submit')
                    .prop('disabled', true);

            },

            success: function(res){

                $('.form-submit')
                    .prop('disabled', false);

                $('.form-response')
                    .html(res.data);

                if(res.success){

                    $('#contact-form')[0]
                        .reset();
                }
            },

            error: function(){

                $('.form-submit')
                    .prop('disabled', false);

                $('.form-response')
                    .html(
                        'Có lỗi xảy ra.'
                    );
            }
        });
    });

});
</script>