<?php 
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
	$platforms = get_option( 'sharewave_platforms_enabled', '' );
if (is_array($platforms) && count($platforms) > 1 ) {
	add_settings_field( 
		'shrk-wv-platforms-order', 
		__( 'Platforms Order', 'sharek-me' ), 
		array( $this, 'sharewave_markup_platforms_order_callback' ), 
		'shrk-wv-advanced-settings-page', 
		'sharewave_advanced_section',
		array(
			'name' 	  => 'sharewave_platforms_enabled',
			'options' => $platforms 
		)
	);	
}


add_settings_field( 
	'shrk-wv-custom-css', 
	__( 'Custom CSS', 'sharek-me' ), 
	array( $this, 'sharewave_markup_custom_css_field_callback' ), 
	'shrk-wv-advanced-settings-page', 
	'sharewave_advanced_section',

);