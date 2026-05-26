<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_button_design', 
	array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_button_placement', 
	array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_mobile_view', 
	array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_button_color', 
	array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);
register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_button_custom_color', 
    array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_button_animation', 
	array(
        'sanitize_callback' => 'sanitize_text_field',
    )
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_space_between_buttons', 
	array(
		'sanitize_callback' => 'intval' 
	) 
);

register_setting( 
	'shrk-wv-style-settings-page', 
	'sharewave_show_more_button_after', 
	array(
		'sanitize_callback' => 'intval'
	) 
);