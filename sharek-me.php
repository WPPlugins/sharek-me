<?php
/**
 * Plugin Name: ShareWave
 * Plugin URI:  https://wordpress.org/plugins/sharek-me/
 * Description: Lightweight social sharing buttons for WordPress. Beautiful, fast, and fully customizable - no external scripts, no trackers.
 * Version:     2.2.1
 * Author:      Mokhtar Bensaid
 * Author URI:  https://mokhtarbensaid.com
 * License:     GPL-2.0+
 * Text Domain: sharek-me
 * Domain Path: /languages
 */

// If accessed directly, deny access.
defined('ABSPATH') || exit;

// Definition of plugin constants.
define('SHRWAVE_VERSION', '2.2.1');
define('SHRWAVE_PATH', plugin_dir_path(__FILE__));
define('SHRWAVE_URL', plugin_dir_url(__FILE__));

// Include essential files.
require_once SHRWAVE_PATH . 'includes/class-main.php';
require_once SHRWAVE_PATH . 'includes/class-activator.php';
require_once SHRWAVE_PATH . 'includes/class-deactivator.php';
require_once SHRWAVE_PATH . 'includes/functions.php';


register_activation_hook(__FILE__, ['ShareWave_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['ShareWave_Deactivator', 'deactivate']);



// Load text domain
function sharewave_load_textdomain() {
    load_plugin_textdomain('sharek-me', false, plugin_basename(dirname(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'sharewave_load_textdomain');

// Run the plugin
function sharewave_run_plugin() {
    sharewave_migrate_legacy_options();
    $plugin = new ShareWave_Main();
    $plugin->sharewave_run();
}
add_action('plugins_loaded', 'sharewave_run_plugin');