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
