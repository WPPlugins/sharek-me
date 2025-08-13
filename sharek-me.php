<?php
/**
 * Plugin Name: Sharek Me
 * Plugin URI:  https://wordpress.org/plugins/sharek-me/
 * Description: Easy social media sharing for WordPress, with customizable buttons for platforms like Facebook, Twitter(X), and LinkedIn and more.
 * Version:     2.1.0
 * Author:      Mokhtar Bensaid
 * Author URI:  https://mokhtarbensaid.com
 * License:     GPL-2.0+
 * Text Domain: sharek-me
 * Domain Path: /languages
 */

// If accessed directly, deny access.
defined('ABSPATH') || exit;

// Definition of plugin constants.
define('SHRKME_VERSION', '2.1.0');
define('SHRKME_PATH', plugin_dir_path(__FILE__));
define('SHRKME_URL', plugin_dir_url(__FILE__));

// Include essential files.
require_once SHRKME_PATH . 'includes/class-main.php';
require_once SHRKME_PATH . 'includes/class-activator.php';
require_once SHRKME_PATH . 'includes/class-deactivator.php';
require_once SHRKME_PATH . 'includes/functions.php';


register_activation_hook(__FILE__, ['Shrk_Me_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['Shrk_Me_Deactivator', 'deactivate']);



// Load text domain
function shrk_me_load_textdomain() {
    load_plugin_textdomain('sharek-me', false, plugin_basename(dirname(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'shrk_me_load_textdomain');

// Run the plugin
function shrk_me_run_plugin() {
    $plugin = new Shrk_Me_Main();
    $plugin->shrk_me_run();
}
shrk_me_run_plugin();
