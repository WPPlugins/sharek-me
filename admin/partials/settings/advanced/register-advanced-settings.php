<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
    'shrk-wv-advanced-settings-page', 
    'sharewave_platforms_enabled',
    array(
        'sanitize_callback' => array( $this, 'sharewave_sanitize_array' ),
    )
);

register_setting( 
	'shrk-wv-advanced-settings-page', 
	'sharewave_custom_css',
    array(
        'sanitize_callback' => 'sanitize_textarea_field',
    )
);