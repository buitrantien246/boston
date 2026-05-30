<?php

// disable query author from anoymous user
if (!is_admin()) {
    // default URL format
    if (preg_match('/author=([0-9]*)/i', $_SERVER['QUERY_STRING']))
        die();
    add_filter('redirect_canonical', 'shapeSpace_check_enum', 10, 2);
}
function shapeSpace_check_enum($redirect, $request)
{
    // permalink URL format
    if (preg_match('/\?author=([0-9]*)(\/*)/i', $request))
        die();
    else
        return $redirect;
}

add_filter('upload_mimes', 'remove_mime_types', 999, 1);
function remove_mime_types($mime_types)
{
    unset($mime_types['htm|html']);
    $mime_types['svg'] = 'image/svg+xml';
    $mime_types['svgz'] = 'image/svg+xml';
    return $mime_types;
}
add_filter('wp_check_filetype_and_ext', 'fix_svg_mime_type_check', 10, 4);
function fix_svg_mime_type_check($data, $file, $filename, $mimes) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    if ($ext === 'svg') {
        $data['ext']  = 'svg';
        $data['type'] = 'image/svg+xml';
    }
    return $data;
}

// wp-sitemaps users disable
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    if ('users' === $name) {
        return false;
    }

    return $provider;
}, 10, 2);


// disable xml
add_filter('xmlrpc_enabled', '__return_false');

// disable rss feed
function itsme_disable_feed()
{
    wp_die(__('No feed available'));
}

add_action('do_feed', 'itsme_disable_feed', 1);
add_action('do_feed_rdf', 'itsme_disable_feed', 1);
add_action('do_feed_rss', 'itsme_disable_feed', 1);
add_action('do_feed_rss2', 'itsme_disable_feed', 1);
add_action('do_feed_atom', 'itsme_disable_feed', 1);
add_action('do_feed_rss2_comments', 'itsme_disable_feed', 1);
add_action('do_feed_atom_comments', 'itsme_disable_feed', 1);

add_action('wp_head', 'wpse33072_wp_head', 1);
/**
 * Remove feed links from wp_head
 */
function wpse33072_wp_head()
{
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
}

// Hide dashboard update notifications for all users
function kinsta_hide_update_nag()
{
  remove_action('admin_notices', 'update_nag', 3);
}

add_action('admin_menu', 'kinsta_hide_update_nag');

remove_action('wp_head', 'wp_generator');
add_filter('the_generator', '__return_empty_string');
// Disable login error messages
// add_filter('login_errors', function () {
//     return '';
// });
