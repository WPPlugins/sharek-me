<?php 

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
	'shrk-me-general-settings-page', 
	'shrk_me_platforms_enabled',
    array(
        'sanitize_callback' => array( $this, 'shrk_me_sanitize_array' ),
    )
);

register_setting( 
	'shrk-me-general-settings-page', 
	'shrk_me_shortcode',
    array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-me-general-settings-page', 
	'shrk_me_posttype',
	array(
        'sanitize_callback' => array( $this, 'shrk_me_sanitize_array' ),
    )
);
