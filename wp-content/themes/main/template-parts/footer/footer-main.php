<?php
$address = get_field('address', 'option');
$hotline = get_field('hotline', 'option');
$email = get_field('email', 'option');
$facebook = get_field('facebook', 'option');
$youtube = get_field('youtube', 'option');
$copyright = get_field('copyright', 'option');
$terms = get_field('terms', 'option');
$privacy = get_field('privacy', 'option');
?>
<div class="footer-main typography color-white" id="lien-he">
    <div class="container">
        <div class="footer-top d-flex justify-between flex-wrap gap-16">
            <a href="<?= home_url() ?>" class="logo-footer">
                <img src="<?= THEME_ASSETS . '/images/logo-footer.svg' ?>" alt="" loading="lazy">
            </a>
            <div class="footer-info">
                <div class="footer-title b-md f-semibold text-uppercase">
                    THE HAVING
                </div>
                <div class="footer-address footer-item d-flex">
                    <span class="icon d-flex align-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="13" viewBox="0 0 10 13" fill="none">
                            <path d="M9.59997 4.39014C9.40883 3.55288 8.9811 2.78803 8.36766 2.18701C7.75423 1.58599 6.98099 1.17399 6.14 1C5.9 0.94 5.64996 0.919883 5.40996 0.879883H4.74999L4.35997 0.930176C3.46276 1.06737 2.62517 1.46323 1.95 2.06982C1.49364 2.46019 1.12494 2.94297 0.868153 3.48584C0.611366 4.02871 0.472308 4.6198 0.460011 5.22021C0.416897 6.48624 0.824371 7.72649 1.60997 8.72021C2.33997 9.67021 3.10002 10.6 3.84002 11.54C4.16002 11.93 4.47002 12.3302 4.78002 12.7202C4.81286 12.7697 4.85743 12.8103 4.90978 12.8384C4.96212 12.8665 5.0206 12.8809 5.08001 12.8809C5.13941 12.8809 5.19789 12.8665 5.25023 12.8384C5.30258 12.8103 5.34716 12.7697 5.37999 12.7202L5.43999 12.6499C6.33999 11.5099 7.24335 10.3767 8.15001 9.25C8.59214 8.72657 8.96518 8.14829 9.26 7.52979C9.71901 6.54995 9.8386 5.44551 9.59997 4.39014ZM5.08001 6.89014C4.68444 6.89014 4.29776 6.7725 3.96886 6.55273C3.63996 6.33297 3.3836 6.02073 3.23223 5.65527C3.08085 5.28982 3.04123 4.88796 3.1184 4.5C3.19557 4.11204 3.38606 3.75529 3.66576 3.47559C3.94547 3.19588 4.30185 3.00539 4.68981 2.92822C5.07777 2.85105 5.47987 2.89111 5.84533 3.04248C6.21078 3.19386 6.52315 3.44991 6.74291 3.77881C6.96267 4.10771 7.08001 4.49457 7.08001 4.89014C7.08001 5.42057 6.86926 5.92913 6.49419 6.3042C6.11912 6.67927 5.61044 6.89014 5.08001 6.89014Z" fill="white" />
                        </svg>
                    </span>
                    <span class="txt"><?= $address ? wp_kses_post($address) : '639 Hoàng Hoa Thám, <br> Phường Vĩnh Phúc, Quận Ba Đình, Tp. Hà Nội' ?></span>
                </div>
                <div class="footer-email footer-item d-flex align-center">
                    <span class="icon d-flex align-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="8" viewBox="0 0 12 8" fill="none">
                            <path d="M10.5 0.290039L8.50002 1.87012C7.73002 2.48012 6.95002 3.08996 6.19002 3.70996C6.09002 3.78996 6.01999 3.81996 5.90999 3.70996L1.68001 0.350098C1.68001 0.350098 1.68001 0.349785 1.62001 0.279785L10.5 0.290039ZM11.55 7C11.55 7.37 11.55 7.41016 11.13 7.41016H1.01003C0.630027 7.41016 0.590044 7.41 0.590044 7V1.06982C0.585789 0.986545 0.585789 0.903103 0.590044 0.819824L0.789995 0.959961L5.64003 4.81982C5.69354 4.88302 5.76016 4.93392 5.83528 4.96875C5.91041 5.00358 5.99223 5.02148 6.07503 5.02148C6.15783 5.02148 6.23965 5.00358 6.31478 4.96875C6.3899 4.93392 6.45652 4.88302 6.51003 4.81982L11.37 0.970215C11.4354 0.911116 11.5057 0.85744 11.58 0.810059L11.55 7Z" fill="white" />
                        </svg>
                    </span>
                    <a href="mailto:<?= $email ? esc_html($email) : 'nblisa@thehaving.edu.vn' ?>" class="txt text-decoration-none color-white"><?= $email ? $email : 'nblisa@thehaving.edu.vn' ?></a>
                </div>
                <div class="footer-phone footer-item d-flex align-center">
                    <span class="icon d-flex align-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="11" viewBox="0 0 10 11" fill="none">
                            <path d="M0.21005 3.8501C0.209198 3.28806 0.290033 2.72872 0.45004 2.18994C0.513888 1.9935 0.601195 1.80542 0.71005 1.62988C0.835269 1.40485 1.01775 1.21717 1.23904 1.08545C1.46033 0.953731 1.71249 0.882667 1.97 0.879883C2.26 0.879883 2.55006 0.879883 2.84005 0.879883C3.02183 0.884441 3.19531 0.956748 3.32663 1.08252C3.45795 1.20829 3.53762 1.37865 3.55002 1.56006C3.55002 1.88006 3.60002 2.20006 3.62002 2.56006C3.63002 2.72991 3.63002 2.89997 3.62002 3.06982C3.60276 3.2554 3.54105 3.43416 3.44009 3.59082C3.33913 3.74748 3.20187 3.87783 3.04001 3.97021L2.19003 4.50977C2.16432 4.51889 2.14291 4.5375 2.12997 4.56152C2.11704 4.58555 2.11349 4.61365 2.12002 4.64014C2.27103 5.65953 2.72379 6.61035 3.42001 7.37012C3.77671 7.76014 4.1876 8.09691 4.64004 8.37012C4.65975 8.38637 4.6845 8.39502 4.71005 8.39502C4.7356 8.39502 4.76035 8.38637 4.78006 8.37012L5.65005 7.83008C5.83106 7.71251 6.03923 7.6434 6.25461 7.62939C6.46998 7.61539 6.68533 7.65687 6.88003 7.75C7.27003 7.92 7.65005 8.1098 8.02005 8.2998C8.12287 8.34789 8.21735 8.41245 8.30002 8.49023C8.39355 8.57777 8.46086 8.68936 8.49441 8.81299C8.52797 8.93662 8.52645 9.06713 8.49002 9.18994C8.37711 9.54214 8.21917 9.87826 8.02005 10.1899C7.91485 10.3447 7.77881 10.4764 7.62051 10.5762C7.46221 10.676 7.28501 10.7418 7.1 10.77C6.63759 10.856 6.16149 10.8322 5.71005 10.7002C4.69882 10.4677 3.75062 10.0168 2.93185 9.37939C2.11308 8.742 1.44348 7.93306 0.969999 7.00977C0.453984 6.03747 0.192579 4.9507 0.21005 3.8501Z" fill="white" />
                            <path d="M9.96999 5.29963C9.97495 5.37956 9.97495 5.45995 9.96999 5.53987C9.9462 5.65271 9.88261 5.75329 9.79079 5.82307C9.69898 5.89285 9.58508 5.92704 9.46999 5.91975C9.35475 5.91749 9.24461 5.87194 9.16128 5.79231C9.07794 5.71268 9.02754 5.60508 9.02004 5.49006C9.00938 5.09497 8.93854 4.70366 8.81002 4.32991C8.62451 3.83934 8.33288 3.39584 7.95601 3.03108C7.57915 2.66632 7.12639 2.38945 6.63003 2.22005C6.56921 2.2023 6.51263 2.17233 6.46364 2.13215C6.41466 2.09198 6.3743 2.04232 6.34499 1.98616C6.31569 1.92999 6.29804 1.86817 6.29311 1.80501C6.28818 1.74185 6.29607 1.67852 6.31631 1.61848C6.33654 1.55845 6.36869 1.50317 6.41085 1.45588C6.45301 1.4086 6.50428 1.37055 6.56161 1.34358C6.61893 1.31662 6.68116 1.30147 6.74447 1.29915C6.80778 1.29682 6.87087 1.30722 6.93001 1.32991C7.49445 1.52307 8.01702 1.82158 8.46999 2.20979C9.25187 2.88661 9.76908 3.81814 9.93001 4.83967C9.93553 4.91624 9.93553 4.99309 9.93001 5.06965C9.93001 5.13965 9.93001 5.21964 9.93001 5.29963H9.96999Z" fill="white" />
                            <path d="M7.71003 5.41972C7.71867 5.51254 7.69949 5.60588 7.65497 5.68779C7.61046 5.7697 7.54262 5.83645 7.46003 5.87968C7.38588 5.92369 7.30125 5.94706 7.21503 5.94706C7.12881 5.94706 7.04412 5.92369 6.96998 5.87968C6.90282 5.84328 6.8463 5.79026 6.80597 5.72538C6.76565 5.66051 6.74292 5.5859 6.73999 5.50956C6.73669 5.22855 6.64511 4.95589 6.47822 4.72978C6.31132 4.50366 6.07757 4.33577 5.81 4.2498C5.75192 4.23082 5.69828 4.20033 5.65241 4.15995C5.60654 4.11958 5.56942 4.07014 5.54322 4.01493C5.51702 3.95973 5.50233 3.89973 5.50007 3.83867C5.4978 3.7776 5.508 3.71695 5.53003 3.65995C5.57496 3.54283 5.66395 3.44764 5.77796 3.39531C5.89197 3.34297 6.02192 3.33739 6.14002 3.37968C6.53074 3.50213 6.88061 3.72883 7.15198 4.03544C7.42336 4.34206 7.60593 4.71721 7.68 5.11992C7.7 5.20992 7.70003 5.31972 7.71003 5.41972Z" fill="white" />
                        </svg>
                    </span>
                    <a href="tel:<?= $hotline ? fn_trim_space($hotline) : '0976198369' ?>" class="txt text-decoration-none color-white"><?= $hotline ? $hotline : '0976 198 369' ?></a>
                </div>
            </div>
            <div class="footer-menu">
                <div class="footer-title b-md f-semibold text-uppercase">
                    LIÊN KẾT NHANH
                </div>
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer-menu',
                        'container'      => false,
                        'menu_class'     => 'footer-menu-list d-flex flex-column gap-8',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    )
                ); ?>
            </div>
            <div class="footer-connect">
                <div class="footer-title b-md f-semibold text-uppercase">
                    KẾT NỐI THE HAVING
                </div>
                <div class="socials d-flex gap-16 flex-column">
                    <div class="social-item d-flex gap-8 align-center justify-start">
                        <a href="<?= isset($facebook['url']) ? $facebook['url'] : '' ?>" class="text-decoration-none color-white facebook d-flex align-center justify-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M19.75 9.99993C19.7519 12.2599 18.9472 14.4464 17.4806 16.1659C16.0141 17.8855 13.982 19.025 11.75 19.3798V12.7299H14.0201L14.4201 10.04H11.8001V7.89983C11.8077 7.72859 11.8494 7.56064 11.9227 7.40569C11.996 7.25074 12.0994 7.112 12.227 6.99749C12.3545 6.88297 12.5036 6.79494 12.6656 6.7387C12.8275 6.68246 12.999 6.65905 13.1701 6.66985H14.5V4.33977C13.586 4.12778 12.6423 4.074 11.71 4.1801C10.9074 4.24178 10.1563 4.59876 9.6021 5.18255C9.04787 5.76633 8.72993 6.53505 8.71001 7.33977V9.99993H6.27006V12.7797H8.66008V19.3998C6.86798 19.1133 5.19543 18.3195 3.84038 17.1122C2.48533 15.9049 1.50449 14.3346 1.01384 12.5873C0.523188 10.8401 0.543212 8.98907 1.0717 7.25286C1.60019 5.51665 2.61494 3.96803 3.99589 2.79046C5.37685 1.61288 7.06628 0.855401 8.86418 0.607838C10.6621 0.360275 12.4932 0.632956 14.141 1.39348C15.7889 2.15401 17.1843 3.37058 18.1624 4.89934C19.1405 6.4281 19.6602 8.20509 19.6601 10.0199L19.75 9.99993Z" fill="white" />
                            </svg>
                        </a>
                        <div class="frame-fanpage" style="width: 100%; height: 130px; overflow: hidden;">
                            <div class="fb-page" data-lazy="true" data-href="<?= isset($facebook['url']) ? $facebook['url'] : '' ?>" data-tabs="timeline" data-width="270" data-height="130" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                                <blockquote cite="<?= isset($facebook['url']) ? $facebook['url'] : '' ?>" class="fb-xfbml-parse-ignore"><a href="<?= isset($facebook['url']) ? $facebook['url'] : '' ?>"><?= isset($facebook['title']) ? $facebook['title'] : '' ?></a></blockquote>
                            </div>
                            <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v17.0"></script>
                        </div>
                    </div>
                    <a target="_blank" href="<?= isset($youtube['url']) ? $youtube['url'] : '' ?>" class="social-item text-decoration-none color-white youtube d-flex gap-8 align-center justify-start">
                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="17" viewBox="0 0 23 17" fill="none">
                            <path d="M18.26 0.740234H4.26001C3.16905 0.740231 2.12258 1.17287 1.35022 1.94336C0.577857 2.71385 0.142663 3.75914 0.140015 4.8501V12.1499C0.142663 13.2409 0.577857 14.2862 1.35022 15.0566C2.12258 15.8271 3.16905 16.2598 4.26001 16.2598H18.26C19.351 16.2598 20.3974 15.8271 21.1698 15.0566C21.9422 14.2862 22.3774 13.2409 22.38 12.1499V4.8501C22.3774 3.75914 21.9422 2.71385 21.1698 1.94336C20.3974 1.17287 19.351 0.740231 18.26 0.740234ZM9.08997 11.8198V5.18018L14.88 8.5L9.08997 11.8198Z" fill="white" />
                        </svg>
                        <span class="title f-bold"><?= isset($youtube['title']) ? $youtube['title'] : '' ?></span>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex justify-between align-center flex-wrap gap-16">
            <div class="copyright"><?= $copyright ? esc_html($copyright) : 'Coppyright c 2025 The Having All rights reseved. Designed by icolor branding' ?></div>
            <div class="links d-flex align-center gap-64 flex-wrap">
                <a href="<?= $terms ? esc_url($terms['url']) : '' ?>" class="terms-link color-white text-decoration-none">
                    <?= $terms ? esc_html($terms['title']) : 'Điều khoản sử dụng' ?>
                </a>
                <a href="<?= $privacy ? esc_url($privacy['url']) : '' ?>" class="privacy-policy-link color-white text-decoration-none">
                    <?= $privacy ? esc_html($privacy['title']) : 'Chính sách bảo mật' ?>
                </a>
            </div>
        </div>
    </div>
</div>