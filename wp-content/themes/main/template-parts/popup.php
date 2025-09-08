<?php
// Template part popup quảng cáo ảnh, responsive, tự hiện
?>

<style>
    .popup-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        display: none;
        justify-content: center;
        align-items: center;
        padding: 1rem;
    }

    .popup-overlay.active {
        display: flex;
    }

    .popup-box {
        position: relative;
        max-width: 50vw;
        height: 90vh;
        overflow: hidden;
        border-radius: 10px;
        background: transparent;
        padding: 1rem;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 640px) {
        .popup-box {
            max-width: 90vw;
            height: auto;
            max-height: 80vh;
        }
    }

    .popup-box a {
        display: flex;
        width: 100%;
        height: 100%;
        text-decoration: none;
        color: #fff;
        
    }
    .popup-box a picture {
        width: 100%;
        height: 100%;
    }
    .popup-box a picture source {
        width: 100%;
        height: 100%;
    }
    .popup-box img {
        display: block;
        max-width: 100%;
        height: auto;
        max-height: 100%;
        object-fit: cover;
        object-position: center;
        border-radius: 10px;
    }

    .popup-close {
        position: absolute;
        top: 0;
        right: 0;
        font-size: 20px;
        background: #fff;
        color: #000;
        border: none;
        border-radius: 50%;
        width: 32px;
        height: 32px;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        transition: .3s;
        padding: 0;
    }

    .popup-close:hover {
        transform: rotate(180deg) scale(1.05);
    }
    @media (max-width: 640px) {
        .popup-close {
            line-height: 1;
            padding-bottom: 3px;
        }
        .popup-close:hover {
            transform: rotate(180deg);
        }
    }
</style>
<?php
$popup_settings = get_field('popup_settings', 'option');
$show = isset($popup_settings['show']) ? $popup_settings['show'] : false;
$image_popup = isset($popup_settings['image_popup']) ? $popup_settings['image_popup'] : '';
if (!$show) {
    return; // Không hiển thị popup nếu tùy chọn không được bật
}
$time_to_show = isset($popup_settings['time_to_show']) ? intval($popup_settings['time_to_show']) : 0;
if ($image_popup) {
    $image_popup = wp_get_attachment_image_url($image_popup['ID'], 'full');
}
// Nếu không có ảnh, sử dụng ảnh mặc định
if (!$image_popup) {
    $image_popup = '<img src="' . THEME_ASSETS . '/images/popup.jpg" alt="" loading="lazy">';
}
$image_mobile = isset($popup_settings['image_mobile']) && !empty($popup_settings['image_mobile']) ? $popup_settings['image_mobile'] : array('url' => THEME_ASSETS . '/images/popup-mobile.jpg');

$popup_link = isset($popup_settings['popup_link']) && !empty($popup_settings['popup_link']) ? $popup_settings['popup_link'] : '#';

?>
<div class="popup-overlay typography" id="popup-box">
    <div class="popup-box">
        <button class="popup-close" aria-label="Đóng">&times;</button>
        <a href="<?= $popup_link ?>" rel="noopener">
            <picture>
                <source srcset="<?= $image_mobile['url'] ?>" media="(max-width: 640px)">
                <?= $image_popup ?>
            </picture>
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const popup = document.getElementById('popup-box');
        const closeBtn = popup.querySelector('.popup-close');

        function openPopup() {
            popup.classList.add('active');
            document.body.classList.add('hidden');
        }

        function closePopup() {
            popup.classList.remove('active');
            document.body.classList.remove('hidden');
        }

        closeBtn.addEventListener('click', closePopup);
        popup.addEventListener('click', function(e) {
            if (e.target === popup) closePopup();
        });

        // Tự động hiển thị popup sau X giây
        setTimeout(openPopup, <?= $time_to_show * 1000 ?>); // đổi 2000 thành 0 nếu muốn hiện ngay lập tức
    });
</script>