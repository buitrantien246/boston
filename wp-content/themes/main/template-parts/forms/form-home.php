<form action="" method="POST" class="tw-form-home d-flex flex-wrap gap-16" id="form-home">
    <?php if (defined('SITE_KEY') && SITE_KEY) {
        echo '<input type="hidden" id="g-recaptcha-response" name="g-recaptcha-response" value="">';
    } ?>
    <div class="form-group d-flex flex-wrap gap-4">
        <label for="fullname" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('Họ tên', 'corex') ?> <span class="required">*</span></label>
        <input id="fullname" name="fullname" type="text" placeholder="<?= __('Nhập tên của bạn', 'corex') ?>" class="form-control tw-text color-primary-800">
        <span class="form-message"></span>
    </div>
    <div class="form-group d-flex flex-wrap gap-4">
        <label for="phone" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('Số điện thoại', 'corex') ?> <span class="required">*</span></label>
        <input id="phone" name="phone" type="text" inputmode="numeric" placeholder="<?= __('Nhập số điện thoại') ?>" class="form-control tw-text color-primary-800">
        <span class="form-message"></span>
    </div>
    <div class="form-group d-flex flex-wrap gap-4">
        <label for="email" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('Email', 'corex') ?> <span class="required">*</span></label>
        <input id="email" name="email" type="email" placeholder="<?= __('Nhập email của bạn', 'corex') ?>" class="form-control tw-text color-primary-800">
        <span class="form-message"></span>
    </div>

    <div class="form-group d-flex flex-wrap gap-4">
        <label for="mst" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('Mã số thuế', 'corex') ?> <span class="required">*</span></label>
        <input id="mst" name="mst" type="text" placeholder="<?= __('Nhập mã số thuế của bạn', 'corex') ?>" class="form-control tw-text color-primary-800">
        <span class="form-message"></span>
    </div>
    <div class="form-group w-100 d-flex flex-wrap gap-4">
        <label for="address" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('Địa chỉ', 'corex') ?></label>
        <input id="address" name="address" type="text" placeholder="<?= __('Nhập địa chỉ của bạn', 'corex') ?>" class="form-control tw-text color-primary-800">
        <span class="form-message"></span>
    </div>

    <div class="form-group d-flex flex-wrap gap-4 form-textarea">
        <label for="cccd-truoc" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('CCCD mặt trước', 'corex') ?><span class="required">*</span></label>
        <input id="cccd-truoc" name="cccd-truoc" type="file" class="form-control" accept="image/*" capture="environment" />
        <div class="box-preview-image">
            <span class="btn-cancel-file">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </span>
        </div>
        <span class="form-message"></span>
    </div>
    <div class="form-group d-flex flex-wrap gap-4 form-textarea">
        <label for="cccd-sau" class="form-label tw-text t-xs t-bold color-primary-500"><?= __('CCCD mặt sau', 'corex') ?><span class="required">*</span></label>
        <input id="cccd-sau" name="cccd-sau" type="file" class="form-control" accept="image/*" capture="environment" />
        <div class="box-preview-image">
            <span class="btn-cancel-file">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </span>
        </div>
        <span class="form-message"></span>
    </div>
    <div class="form-bottom d-flex align-center flex-wrap gap-16">
        <?php
        $terms = get_field('terms_and_conditions', 'option');
        $agreement = get_field('agreement', 'option');
        ?>
        <label class="form-label checkbox">
            <input type="checkbox" class="" name="terms" id="terms" value="1" required>
            <span class="terms-and-conditions-checkbox-text">Tôi đã đọc và đồng ý với <a href="<?= $terms['url'] ?>" target="_blank" class="terms-and-conditions-link color-primary hover-color-yellow"><?= isset($terms['title']) && !empty($terms['title']) ? $terms['title'] : 'Điều khoản, điều kiện' ?></a></span> và <a href="<?= $agreement['url'] ?>" class="color-primary hover-color-yellow" target="_blank" rel=""><?= isset($agreement['title']) && !empty($agreement['title']) ? $agreement['title'] : 'Thỏa thuận chi tiết' ?></a><span class="required" title="bắt buộc">*</span>
        </label>

        <div class="note"><?= __('Sau khi hoàn tất điền thông tin và đồng ý với các Điều khoản, điều kiện và Thỏa thuận chi tiết, click nút TẠO LINK AFFILIATE để tiến hành khởi tạo link và tài khoản Affiliate Marketing.') ?></div>
        <button class="form-submit tw-text text-uppercase t-lg t-bold color-white bg-gradient-03 d-flex align-center justify-center" type="submit">
            <span><?= __('Tạo link Affiliate') ?></span>
        </button>
        <div class="lds-ring">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
        <div class="form-response t-md t-bold"></div>
    </div>
</form>
<?php
if (defined('SITE_KEY') && defined('SECRET_KEY') && SITE_KEY && SECRET_KEY) {
?>
    <script src="https://www.google.com/recaptcha/api.js?render=<?= SITE_KEY ?>"></script>
    <script>
        grecaptcha.ready(function() {
            // do request for recaptcha token
            // response is promise with passed token
            grecaptcha.execute('<?= SITE_KEY ?>', {
                    action: 'validate_captcha'
                })
                .then(function(token) {
                    // add token value to form
                    document.getElementById('g-recaptcha-response').value = token;
                });
        });
    </script>
<?php
}
?>
<script>
    jQuery(document).ready(function($) {
        $('.form-group .form-control').focusin(function() {
            $(this).parents('.form-group').addClass('focus');
        }).focusout(function() {
            $(this).parents('.form-group').removeClass('focus');
        });
        // handle file input preview
        $('.form-textarea input[type="file"]').on('change', function() {
            const fileInput = $(this);
            const files = fileInput[0].files;
            const boxPreview = fileInput.siblings('.box-preview-image');
            // remove any existing images in the preview box
            boxPreview.find('img').remove();
            boxPreview.removeClass('has-image');

            if (files.length > 0) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file && file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = $('<img>').attr('src', e.target.result).addClass('preview-image');
                            boxPreview.append(img);
                            // add class to show the preview box
                            boxPreview.addClass('has-image');
                            boxPreview.find('.btn-cancel-file').off('click').on('click', function() {
                                fileInput.val('');
                                boxPreview.removeClass('has-image');
                                // only remove the image, not the box
                                boxPreview.find('img').remove();
                            });
                        };
                        reader.readAsDataURL(file);
                    }
                }
            }
        });
        Validator({
            form: '#form-home',
            formGroupSelector: '.form-group',
            errorSelector: '.form-message',
            classError: 'invalid',
            rules: [
                Validator.isRequired('#fullname', '<?= __("Vui lòng điền vào trường này") ?>'),
                Validator.isText('#fullname', '<?= __("Họ và tên không hợp lệ") ?>'),
                Validator.isRequired('#phone', '<?= __("Vui lòng điền vào trường này") ?>'),
                Validator.isPhone('#phone', '<?= __("Số điện thoại không hợp lệ") ?>'),
                Validator.isRequired('#email', '<?= __("Vui lòng điền vào trường này") ?>'),
                Validator.isEmail('#email', '<?= __("Email không hợp lệ") ?>'),
                Validator.isRequired('#mst', '<?= __("Vui lòng điền vào trường này") ?>'),
                Validator.isRequired('#cccd-truoc', '<?= __("Vui lòng tải lên ảnh mặt trước của CCCD") ?>'),
                Validator.isFileImage('#cccd-truoc', '<?= __("Định dạng ảnh tải lên không hợp lệ") ?>'),
                // Validator.isSizeFile('#cccd-truoc', 10, ''),
                Validator.isRequired('#cccd-sau', '<?= __("Vui lòng tải lên ảnh mặt sau của CCCD") ?>'),
                Validator.isFileImage('#cccd-sau', '<?= __("Định dạng ảnh tải lên không hợp lệ") ?>'),

            ],
            //nếu không truyền vào callback submit sẽ nhận trường hợp submit mặc định của form
            onSubmit: (data) => {

                const token = $('#contact_nonce').val();
                const formElement = document.querySelector('#form-home');
                const formData = new FormData(formElement);
                formData.append('action', 'formCommonAjax');
                formData.append('nonce', token);
                formData.append('postTitle', 'fullname');
                formData.append('postType', 'register');

                jQuery.ajax({
                    type: 'POST',
                    url: obj.AJAX_URL,
                    data: formData,
                    processData: false, // bắt buộc
                    contentType: false,
                    // dataType: 'JSON',
                    beforeSend: () => {
                        $('#form-home').addClass('loading');
                        $('#form-home .lds-ring').fadeIn();
                        $('#form-home .form-group').addClass('disabled');
                        $('#form-home .form-control').attr('disabled', true);
                        $('#form-home .form-submit').attr('disabled', true).addClass('disabled');
                        $('#form-home .form-response').removeClass('success failed').html('');

                    },
                    complete: () => {},
                    success: (res) => {
                        $('#form-home').removeClass('loading');
                        $('#form-home .lds-ring').hide();
                        $('#form-home .form-group').removeClass('disabled');
                        $('#form-home .form-control').attr('disabled', false);
                        $('#form-home .form-submit').attr('disabled', false).removeClass('disabled');
                        if (res.success) {
                            $('#form-home').trigger('reset');
                            const boxPreview = $('.box-preview-image');
                            boxPreview.removeClass('has-image');
                            boxPreview.find('img').remove();
                            $('#form-home .form-response').addClass('success');
                        } else {
                            $('#form-home .form-response').addClass('failed');
                        }

                        $('#form-home .form-response').html(res.data);
                    },
                    error: (jqXHR, textStatus, errorThrown) => {
                        $('#form-home').removeClass('loading');
                        $('#form-home .lds-ring').hide();
                        $('#form-home .form-group').removeClass('disabled');
                        $('#form-home .form-control').attr('disabled', false);
                        $('#form-home .form-submit').attr('disabled', false).removeClass('disabled');
                        $('#form-home .form-response').addClass('failed');
                        $('#form-home .form-response').html('<?= __("Đã xảy ra lỗi, vui lòng thử lại sau") ?>');
                        console.log('The following error occured: ' + jqXHR, textStatus, errorThrown);
                    }
                });
            }
        });
    });
</script>