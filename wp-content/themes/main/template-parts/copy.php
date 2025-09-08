<?php
$link = isset($args['link']) ? $args['link'] : '';
if (empty($link)) {
    $link = get_the_permalink();
}
$svg = isset($args['svg']) ? $args['svg'] : '';
if (empty($svg)) {
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M8.93957 15.0571C7.88087 16.1549 6.15674 16.2562 4.97683 15.2898C4.27413 14.6814 3.91519 13.7666 4.01665 12.8427C4.10451 12.1615 4.42288 11.5309 4.91882 11.0557L6.83652 9.13676C7.22697 8.74619 7.22697 8.11309 6.83652 7.72252C6.44595 7.33208 5.81283 7.33208 5.42225 7.72252L3.54524 9.60018C2.68965 10.4252 2.15007 11.5239 2.02027 12.7053C1.77782 15.3664 3.73847 17.7201 6.39953 17.9625C7.82858 18.0928 9.24172 17.5819 10.2571 16.568L12.2629 14.563C12.6533 14.1724 12.6533 13.5393 12.2629 13.1488C11.8723 12.7583 11.2392 12.7583 10.8486 13.1488L8.93957 15.0571Z" fill="currentColor" />
            <path d="M16.109 2.97763C14.1178 1.51469 11.3527 1.74405 9.62976 3.51507L7.74206 5.40339C7.35161 5.79396 7.35161 6.42706 7.74206 6.81763C8.13263 7.20807 8.76575 7.20807 9.15632 6.81763L11.074 4.90196C12.1096 3.83093 13.7851 3.71029 14.9634 4.62191C16.1762 5.61639 16.3532 7.40573 15.3587 8.61853C15.3005 8.68951 15.2389 8.75762 15.1741 8.82263L13.1684 10.8283C12.7779 11.2189 12.7779 11.852 13.1684 12.2426C13.559 12.633 14.1921 12.633 14.5827 12.2426L16.5884 10.2369C18.4766 8.34261 18.4718 5.27631 16.5775 3.38808C16.4303 3.24136 16.2738 3.10428 16.109 2.97763Z" fill="currentColor" />
            <path d="M7.74217 10.8302L10.8498 7.72264C11.2404 7.33204 11.8737 7.33204 12.2643 7.72264C12.6549 8.11323 12.6549 8.7465 12.2643 9.1371L9.15666 12.2447C8.76605 12.6353 8.13278 12.6353 7.74217 12.2447C7.35157 11.8541 7.35157 11.2208 7.74217 10.8302Z" fill="currentColor" />
        </svg>';
}
$label = isset($args['label']) ? $args['label'] : '';
?>
<div class="copy-wrapper"> <!-- Wrapper for positioning context -->
    <span class="copy-tooltip"><?= __('Sao chép vào bảng ghi tạm'); ?></span>
    <a href="#" data-clipboard-text="<?= $link ?>" class="copy color-primary hover-color-yellow d-flex align-center justify-center gap-8 text-decoration-none" title="<?= __('Sao chép liên kết'); ?>">
        <?= $svg ?>
        <?= $label ? '<span>' . $label . '</span>' : '' ?>
    </a>
</div>
<style>
    .copy-wrapper {
        position: relative;
        display: inline-block
    }

    .copy-tooltip {
        position: absolute;
        bottom: 100%;
        left: 50%;
        -webkit-transform: translateX(-50%);
        transform: translateX(-50%);
        background-color: #161617;
        color: #fff;
        padding: 5px 10px 7px;
        border-radius: 4px;
        font-size: 12px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        -webkit-transition: opacity .3s ease, visibility .3s ease;
        transition: opacity .3s ease, visibility .3s ease;
        margin-bottom: 5px;
        z-index: 10
    }

    .copy-tooltip.show {
        opacity: 1;
        visibility: visible
    }
</style>
<script>
    document.addEventListener('click', function(event) {
        // Check if the clicked element is the copy button or inside it
        const copyButton = event.target.closest('.copy');

        if (copyButton) {
            event.preventDefault(); // Prevent default link behavior
            const textToCopy = copyButton.getAttribute('data-clipboard-text');
            const wrapper = copyButton.closest('.copy-wrapper'); // Find the wrapper
            const tooltip = wrapper ? wrapper.querySelector('.copy-tooltip') : null; // Find the tooltip within the wrapper

            if (textToCopy && tooltip) {
                navigator.clipboard.writeText(textToCopy).then(() => {
                    // Show the tooltip
                    tooltip.classList.add('show');

                    // Hide the tooltip after 2 seconds
                    setTimeout(() => {
                        tooltip.classList.remove('show');
                    }, 1000);
                }).catch(err => {
                    console.error('Không thể sao chép:', err); // Log error
                    // Optionally show an error message to the user
                    alert('Không thể sao chép liên kết.');
                });
            }
        }
    });
</script>