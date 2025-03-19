<?php 


// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
	$platforms = get_option( 'shrk_me_platforms_enabled', '' );
if (is_array($platforms) && count($platforms) > 1 ) {
	add_settings_field( 
		'shrk-me-platforms-order', 
		__( 'Platforms Order', 'sharek-me' ), 
		array( $this, 'shrk_me_markup_platforms_order_callback' ), 
		'shrk-me-advanced-settings-page', 
		'shrk_me_advanced_section',
		array(
			'name' 	  => 'shrk_me_platforms_enabled',
			'options' => $platforms 
		)
	);	
}


add_settings_field( 
	'shrk-me-custom-css', 
	__( 'Custom CSS', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_custom_css_field_callback' ), 
	'shrk-me-advanced-settings-page', 
	'shrk_me_advanced_section',

);