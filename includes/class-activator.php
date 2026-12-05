<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

class ShareWave_Activator{
    public static function activate() {
        
        sharewave_migrate_legacy_options();
        if (!get_option('sharewave_activation_time')) {
            update_option('sharewave_activation_time', time());
        }
    }
}
