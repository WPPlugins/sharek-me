<?php 

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
	'shrk-me-general-settings-page', 
	'shrk_me_platforms_enabled',
    array(
        'sanitize_callback' => array(new Shrk_Me_Admin(), 'shrk_me_sanitize_array'),
    )
);

register_setting( 
	'shrk-me-general-settings-page', 
	'shrk_me_posttype',
	array(
        'sanitize_callback' => array(new Shrk_Me_Admin(), 'shrk_me_sanitize_array'),
    )
);
