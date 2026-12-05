<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

function sharewave_review_notice() {
    $activation_time = get_option('sharewave_activation_time', 0);
    $last_notice_time = get_option('sharewave_last_notice_time', 0);


    if (!$activation_time || (time() - $activation_time) < (7 * 24 * 60 * 60)) {
        return;
    }

    if ($last_notice_time && (time() - $last_notice_time) < (30 * 24 * 60 * 60)) {
        return;
    }

    ?>
    <div class="notice notice-info is-dismissible khattat-review-notice">
        <p>🥰 
            <?php 
            echo wp_kses_post( 
                sprintf(
                    /* translators: %s is the a link */
                    __( 'You have used: <strong>ShareWave</strong> for over 7 days! If you love the plugin, please leave a <a href="%s" target="_blank">positive review</a> to help me improve. Thank you!', 'sharek-me' ), 
                    esc_url( 'https://wordpress.org/support/plugin/sharek-me/reviews/#new-post' ) 
                ) 
            );
            ?>  
            ❤️
        </p>
    </div>

    <?php
    update_option('sharewave_last_notice_time', time());
}
add_action('admin_notices', 'sharewave_review_notice');

/**
 * Recover settings from Sharek Me without overriding existing ShareWave values.
 * This runs on normal requests as plugin upgrades do not run activation hooks.
 */
function sharewave_migrate_legacy_options() {
    if ('1' === get_option('sharewave_legacy_options_migrated')) {
        return;
    }

    $keys = [
        'activation_time', 'last_notice_time', 'platforms_enabled', 'posttype',
        'shortcode', 'button_design', 'button_placement', 'button_color',
        'button_custom_color', 'button_animation', 'space_between_buttons',
        'show_more_button_after', 'mobile_view', 'custom_css',
    ];

    foreach ($keys as $key) {
        $legacy = get_option('shrk_me_' . $key, null);
        // Preserve explicitly saved values, including an empty string or array.
        if (null !== $legacy && null === get_option('sharewave_' . $key, null)) {
            add_option('sharewave_' . $key, $legacy);
        }
    }
    update_option('sharewave_legacy_options_migrated', '1');
}
