<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

class Shrk_Me_Deactivator {
    public static function deactivate() {
        if (get_option('shrk_me_activation_time')) {
            delete_option( 'shrk_me_activation_time' );
        }
        if (get_option('shrk_me_last_notice_time')) {
            delete_option( 'shrk_me_last_notice_time' );
        }
        
    }
}
