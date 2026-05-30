<?php
add_action('wp_insert_post_type_form', 'tw_send_mail', 1, 10);
function tw_send_mail($data)
{
    $data = $data;
    $fullname = $data['FullName'];
    $email = $data['Email'];
    $phone = $data['Phone'];
    $message = $data['Message'];
    $to = $data['EmailTo'];
    if (empty($to)) {
        $to = get_option('admin_email');
    }
    $subject = get_bloginfo('title') . ' - Đăng ký nhận tư vấn';
    $body = '<p>Thông tin khách hàng:</p>';
    $body .= '<p>Họ và tên: <b>' . $fullname . '</b></p>';
    $body .= '<p>Điện thoại: <b>' . $phone . '</b></p>';
    $body .= '<p>Email: <b>' . $email . '</b></p>';
    $body .= '<p>Nội dung yêu cầu: <b>' . $message . '</b></p>';
    $body .= '<div> -- <br>Email gửi từ website: <a href="' . home_url() . '">' . home_url() . '</a></div>';
    $headers = array('Content-Type: text/html; charset=UTF-8');
    return wp_mail($to, $subject, $body, $headers);
}