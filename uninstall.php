<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

// Delete stored options.
delete_option( 'sharewave_activation_time' );
delete_option( 'sharewave_last_notice_time' );

delete_option( 'sharewave_platforms_enabled' );
delete_option( 'sharewave_posttype' );

delete_option( 'sharewave_button_design' );
delete_option( 'sharewave_button_placement' );
delete_option( 'sharewave_button_color' );
delete_option( 'sharewave_button_custom_color' );
delete_option( 'sharewave_button_animation' );
delete_option( 'sharewave_space_between_buttons' );
delete_option( 'sharewave_show_more_button_after' );


delete_option( 'sharewave_custom_css' );
delete_option( 'sharewave_shortcode' );
delete_option( 'sharewave_mobile_view' );
delete_option( 'sharewave_legacy_options_migrated' );
