<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
	'shrk-me-advanced-settings-page', 
	'shrk_me_custom_css',
    array(
        'type'              => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    )
);