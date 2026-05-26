<?php 
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
	'shrk-wv-general-settings-page', 
	'sharewave_platforms_enabled',
    array(
        'sanitize_callback' => array( $this, 'sharewave_sanitize_array' ),
    )
);

register_setting( 
	'shrk-wv-general-settings-page', 
	'sharewave_shortcode',
    array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-general-settings-page', 
	'sharewave_posttype',
	array(
        'sanitize_callback' => array( $this, 'sharewave_sanitize_array' ),
    )
);
