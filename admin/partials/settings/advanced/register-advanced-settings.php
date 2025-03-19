<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
    'shrk-me-advanced-settings-page', 
    'shrk_me_platforms_enabled',
    array(
        'sanitize_callback' => array( $this, 'shrk_me_sanitize_array' ),
    )
);

register_setting( 
	'shrk-me-advanced-settings-page', 
	'shrk_me_custom_css',
    array(
        'sanitize_callback' => 'sanitize_textarea_field',
    )
);