<?php

/**
 * Author: KhanhNguyen <khanhnguyen.icolor@gmail.com>
 * Last Edited: June 28, 2025
 * Edited By: KhanhNguyen
 */
class FormCommon
{
    private static $_instance = null;
    // private $fields;

    public function __construct($fields = array())
    {
        $this->fields = $fields;
        add_action('wp_ajax_formCommonAjax', array($this, 'formCommonAjax'));
        add_action('wp_ajax_nopriv_formCommonAjax', array($this, 'formCommonAjax'));
        add_action('init', array($this, 'initRegisterPostType'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue'));
    }

    public static function instance()
    {
        if (is_null(self::$_instance)) { //self::$_instance = FormCommon::$_instance
            self::$_instance = new self(); 
        }
        return self::$_instance;
    }

    public static function security()
    {
        wp_nonce_field('form_submit', 'contact_nonce');
    }

    public function enqueue()
    {
        wp_enqueue_script('contact-form-js', THEME_URI . '/inc/contact-form/FormAjax.js', array('jquery'));
        $wp_script_data = array(
            'AJAX_URL' => ADMIN_AJAX_URL,
            'HOME_URL' => HOME_URL
        );
        wp_localize_script('contact-form-js', 'obj', $wp_script_data);
    }

    /**
     * Post Type: Form.
     */

    public function initRegisterPostType()
    {
        $labels = [
            "name" => __("Form", "corex"),
            "singular_name" => __("Form", "corex"),
        ];

        $args = [
            "label" => __("Form", "corex"),
            "labels" => $labels,
            "description" => "",
            "public" => true, // quan tâm
            "publicly_queryable" => true,
            "show_ui" => true, // quan tâm
            "show_in_rest" => false,
            "rest_base" => "",
            "rest_controller_class" => "WP_REST_Posts_Controller",
            "has_archive" => false,
            "show_in_menu" => true,
            "show_in_nav_menus" => true,
            "delete_with_user" => false,
            "exclude_from_search" => false,
            "capability_type" => "post",
            "map_meta_cap" => true,
            "hierarchical" => false,
            "rewrite" => ["slug" => "contact", "with_front" => true],
            "query_var" => true,
            "menu_icon" => "dashicons-email",
            "supports" => ["title", "custom-fields"],
            // Block SEO data form
            'capabilities' => array(
                'create_posts' => false,
            ),
            'map_meta_cap' => true,
            'publicly_queryable'  => false
        ];

        register_post_type("register", $args);
    }

    public function formCommonAjax()
    {
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'form_submit')) {
            wp_send_json_error(__('Không thể xác nhận mã khoá bảo mật', 'corex'));
            exit;
        }
        $has_captcha = defined('SITE_KEY') && defined('SECRET_KEY') && SITE_KEY && SECRET_KEY;
        // Verify reCAPTCHA for vinhomes site
        if ($has_captcha) {
            if (!$this->verifyRecaptcha()) {
                wp_send_json_error(__('Xác thực reCAPTCHA thất bại', 'corex'));
                return;
            }
        }
        $meta = $_POST;
        unset($meta['action'], $meta['nonce'], $meta['postTitle'], $meta['postType']);
        $post_arr = array(
            'post_title'  => $_POST[$_POST['postTitle']] ?? '',
            'post_status' => 'pending',
            'post_type'   => $_POST['postType'],
            'post_content' => '',
            'meta_input'  => array_merge($meta, ['is_new' => 1])
        );
        $allowed_ext = ['png', 'jpg', 'jpeg', 'gif', 'pdf', 'heic', 'heif', 'webp', 'tiff', 'bmp', 'avif'];
        $max_size = 5 * 1024 * 1024; // 5MB
        $attachment_id_front = $this->handleCCCDUpload('cccd-truoc', $post_arr, $allowed_ext, $max_size);
        $attachment_id_back  = $this->handleCCCDUpload('cccd-sau', $post_arr, $allowed_ext, $max_size);

        $resp = wp_insert_post($post_arr);

        if ($resp) {
            $post_data = [
                'FullName' => $post_arr['meta_input']['fullname'] ?? '',
                'Phone'    => $post_arr['meta_input']['phone'] ?? '',
                'Email'    => $post_arr['meta_input']['email'] ?? '',
            ];
            $sendmail = get_field('send_email_notification', 'option');
            if ($sendmail && $sendmail == true) {
                $to = get_field('email_to', 'option');
                $post_data['EmailTo'] = $to;
                do_action('wp_insert_post_type_form', $post_data);
            }
            wp_send_json_success(__('Gửi thành công', 'corex'));
        } else {
            wp_send_json_error(__('Lỗi, không thể tạo liên hệ mới', 'corex'));
        }
    }

    private function verifyRecaptcha()
    {
        if (!isset($_POST['g-recaptcha-response'])) {
            return false;
        }

        $recaptcha_secret = SECRET_KEY;
        $response = wp_remote_post('https://www.google.com/recaptcha/api/siteverify', array(
            'body' => array(
                'secret' => $recaptcha_secret,
                'response' => $_POST['g-recaptcha-response']
            )
        ));

        if (is_wp_error($response)) {
            return false;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        return isset($body['success']) && $body['success'] === true;
    }

    private function handleCCCDUpload($file_key, &$post_arr, $allowed_ext, $max_size)
    {
        if (!isset($_FILES[$file_key]) || empty($_FILES[$file_key]['name'])) {
            return null;
        }

        $file = $_FILES[$file_key];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed_mime = [
            'image/jpeg',
            'image/pjpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/bmp',
            'image/tiff',
            'image/heic',
            'image/heif',
            'image/avif',
            'application/pdf'
        ];

        if ($file['size'] > $max_size) {
            wp_send_json_error(sprintf(__('Tệp "%s" không được vượt quá 5MB!', 'corex'), $file_key));
            exit;
        }

        if (!in_array($ext, $allowed_ext)) {
            wp_send_json_error(sprintf(__('Định dạng tệp "%s" không hợp lệ!', 'corex'), $file_key));
            exit;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowed_mime)) {
            wp_send_json_error(sprintf(__('Loại file "%s" không hợp lệ (%s)', 'corex'), $file_key, $mime));
            exit;
        }
        // Load media helper 1 lần
        static $media_loaded = false;
        if (!$media_loaded) {
            require_once ABSPATH . 'wp-admin/includes/image.php';
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';
            $media_loaded = true;
        }

        $attachment_id = media_handle_upload($file_key, 0); // VD: $attachment_id = 57;
        if (is_wp_error($attachment_id)) {
            wp_send_json_error(sprintf(__('Tải lên "%s" thất bại!', 'corex'), $file_key));
            exit;
        }

        $post_arr['meta_input'][$file_key] = $attachment_id;
        return $attachment_id;
    }
}
// Thêm badge số post mới vào menu
add_filter('add_menu_classes', function ($menu) {
    $new_posts_query = new WP_Query([
        'post_type'      => 'register',
        'post_status'    => 'any',
        'meta_key'       => 'is_new',
        'meta_value'     => '1',
        'posts_per_page' => -1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ]);
    $new_count = $new_posts_query->post_count;

    if ($new_count > 0) {
        foreach ($menu as $key => $item) {
            if (strpos($item[2], 'edit.php?post_type=register') !== false) {
                $menu[$key][0] .= sprintf(
                    ' <span class="update-plugins count-%1$d"><span class="plugin-count">%1$d</span></span>',
                    $new_count
                );
                break;
            }
        }
    }
    return $menu;
});

// Gắn class .is-new vào post row nếu có meta
add_filter('post_class', function ($classes, $class, $post_id) {
    if (get_post_type($post_id) === 'register' && get_post_meta($post_id, 'is_new', true) == 1) {
        $classes[] = 'is-new';
    }
    return $classes;
}, 10, 3);

// Style cho post mới
add_action('admin_head', function () {
    $screen = get_current_screen();
    if ($screen->post_type === 'register') {
        echo '<style>
            .is-new {
                background-color: #fff7d6 !important;
            }
        </style>';
    }
});

// Hoãn việc reset trạng thái sang shutdown
add_action('load-edit.php', function () {
    if (!is_admin()) return;

    $screen = get_current_screen();
    if ($screen && $screen->post_type === 'register') {
        add_action('shutdown', function () {
            $new_posts = get_posts([
                'post_type'   => 'register',
                'post_status' => 'any',
                'meta_key'    => 'is_new',
                'meta_value'  => '1',
                'numberposts' => -1,
                'fields'      => 'ids',
            ]);

            foreach ($new_posts as $post_id) {
                update_post_meta($post_id, 'is_new', 0);
            }
        });
    }
});
