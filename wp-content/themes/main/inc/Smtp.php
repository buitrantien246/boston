<?php

/**
 * Author: KhanhNguyen <khanhnguyen.icolor@gmail.com>
 * Last Edited: June 28, 2025
 * Edited By: KhanhNguyen
 */
if (defined('SMTP_HOST') && defined('SMTP_PORT') && defined('SMTP_USERNAME') && defined('SMTP_PASSWORD') && defined('SMTP_SECURE') && defined('SMTP_NAME')) {
   
    add_action('phpmailer_init', 'custom_mail_smtp_server');
    function custom_mail_smtp_server($phpmailer)
    {

        $phpmailer->isSMTP();
        $phpmailer->IsHTML(true);
        $phpmailer->Host = SMTP_HOST;
        $phpmailer->SMTPAuth = true; // Force it to use Username and Password to authenticate
        $phpmailer->Port = SMTP_PORT;
        $phpmailer->Username = SMTP_USERNAME;
        $phpmailer->Password = SMTP_PASSWORD;
        $phpmailer->SMTPSecure = SMTP_SECURE; // Choose SSL or TLS, if necessary for your server
        $phpmailer->From = SMTP_USERNAME;
        $phpmailer->FromName = SMTP_NAME;
        $phpmailer->setfrom(SMTP_USERNAME, SMTP_NAME);
        //$phpmailer->SMTPDebug  = 1;
    }
}
