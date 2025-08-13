<?php
// If accessed directly, deny access.
defined('ABSPATH') || exit;

// Delete stored options.
delete_option( 'shrk_me_activation_time' );
delete_option( 'shrk_me_last_notice_time' );

delete_option( 'shrk_me_platforms_enabled' );
delete_option( 'shrk_me_posttype' );

delete_option( 'shrk_me_button_design' );
delete_option( 'shrk_me_button_placement' );
delete_option( 'shrk_me_button_color' );
delete_option( 'shrk_me_button_custom_color' );
delete_option( 'shrk_me_button_animation' );
delete_option( 'shrk_me_space_between_buttons' );
delete_option( 'shrk_me_show_more_button_after' );


delete_option( 'shrk_me_custom_css' );