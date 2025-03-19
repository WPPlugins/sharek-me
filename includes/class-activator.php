<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

class Shrk_Me_Activator {
    public static function activate() {
        
        if (!get_option('shrk_me_activation_time')) {
            update_option('shrk_me_activation_time', time());
        }
    }
}
