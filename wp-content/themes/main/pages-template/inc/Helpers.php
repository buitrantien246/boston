<?php
/**
 * Author: KhanhNguyen <khanhnguyen.icolor@gmail.com>
 * Last Edited: June 28, 2025
 * Edited By: KhanhNguyen
 */

/**
 * Remove space
 * @param $string
 * @return mixed
 */
function fn_trim_space($string) {
    $string = preg_replace('/\s+/', ' ', $string);
    return $string;
}

/**
 * Remove accent with specific separator
 * @param $str
 * @param string $separator
 * @return mixed
 */
function fn_remove_accent($str, $separator = ' ') {
    $str = preg_replace("/(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ)/", 'a', $str);
    $str = preg_replace("/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ)/", 'e', $str);
    $str = preg_replace("/(ì|í|ị|ỉ|ĩ)/", 'i', $str);
    $str = preg_replace("/(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ)/", 'o', $str);
    $str = preg_replace("/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ)/", 'u', $str);
    $str = preg_replace("/(ỳ|ý|ỵ|ỷ|ỹ)/", 'y', $str);
    $str = preg_replace("/(đ)/", 'd', $str);
    $str = preg_replace("/(À|Á|Ạ|Ả|Ã|Â|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/", 'A', $str);
    $str = preg_replace("/(È|É|Ẹ|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/", 'E', $str);
    $str = preg_replace("/(Ì|Í|Ị|Ỉ|Ĩ)/", 'I', $str);
    $str = preg_replace("/(Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/", 'O', $str);
    $str = preg_replace("/(Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/", 'U', $str);
    $str = preg_replace("/(Ỳ|Ý|Ỵ|Ỷ|Ỹ)/", 'Y', $str);
    $str = preg_replace("/(Đ)/", 'D', $str);
    $str = str_replace(array("&quot;", ":", ".", "'", ",", ";", ")", "(", "?", "@", "%", "*", "&", "^", "!", "=", "{", "}", "\\", '"', '-', '‘', '’', '•'), " ", $str);
    $str = trim($str);
    $str = stripslashes($str);
    $str = str_replace(array(' ', '--', '|', "/", '_', "[", "]", "+"), $separator, $str);
    $str = strtolower($str);
    return fn_trim_space($str);
}


/** 
 * 
 *  function này tạo ra chỉ dùng lấy permalink cho duy nhất một
 *  page cùng một template nếu có hai page dùng chung một 
 *  template thì chỉ lấy chỉ số đầu tiên 
 *  
 *  @param  string  $template_name - (Đường dẫn từ pages-template bắt buộc có đuôi file .php)
 *  @return string                 - (trả lại link đầu tiên trong mảng kết quả đã esc_url)
 *  @example                       - get_permalink_by_page_template('pages-template/news.php');
 *  
 */
function get_permalink_by_page_template($template_name)
{
    $permalink = '#';
    // Get all pages with the specified template name.

    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => $template_name,
    ));

    // If no pages were found, return an empty string.

    if (!empty($pages) && count($pages) > 0) {
        // Get the first page in the results.
        $page = $pages[0];
        // Return the permalink of the page.
        $permalink = esc_url(get_permalink($page->ID));
    }
    wp_reset_postdata();

    return $permalink;
}
/** 
 * 
 *  function này tạo ra chỉ dùng lấy 'name page' cho duy nhất một
 *  page cùng một template nếu có hai page dùng chung một 
 *  template thì chỉ lấy chỉ số đầu tiên 
 *  
 *  @param  string  $template_name - (Đường dẫn từ pages-template bắt buộc có đuôi file .php)
 *  @return string                 - (trả lại post_title đầu tiên trong mảng kết quả đã esc_html)
 *  @example                       - get_permalink_by_page_template_name('pages-template/news.php');
 *  
 */
function get_title_by_page_template($template_name)
{
    $title = '';
    // Get all pages with the specified template name.
    $pages = get_pages(array(
        'meta_key' => '_wp_page_template',
        'meta_value' => $template_name,
    ));

    // If no pages were found, return an empty string.
    
    if (!empty($pages) && count($pages) > 0) {
        // Get the first page in the results.
        $page = $pages[0];
        // Return the permalink of the page.
        $title = esc_html($page->post_title);
    }
    wp_reset_postdata();

    return $title;
}
