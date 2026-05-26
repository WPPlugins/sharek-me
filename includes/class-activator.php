<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

class ShareWave_Activator{
    public static function activate() {
        
        if (!get_option('sharewave_activation_time')) {
            update_option('sharewave_activation_time', time());
        }
    }
}
