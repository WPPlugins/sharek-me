<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

class ShareWave_Deactivator {
    public static function deactivate() {
        if (get_option('sharewave_activation_time')) {
            delete_option( 'sharewave_activation_time' );
        }
        if (get_option('sharewave_last_notice_time')) {
            delete_option( 'sharewave_last_notice_time' );
        }
        
    }
}
