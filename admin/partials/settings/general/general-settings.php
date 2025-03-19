
<?php

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

add_settings_field( 
	'shrk-me-platforms', 
	__( 'Platforms Enabled', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_platforms_fields_callback' ), 
	'shrk-me-general-settings-page', 
	'shrk_me_general_section',
	array(
		'name' 		=> 'shrk_me_platforms_enabled',
		'value' 	=> get_option( 'shrk_me_platforms_enabled' ),
		'options' 	=> array(
			'facebook-f'		 => __( 'Facebook', 'sharek-me' ),
			'x-twitter'			 => __( 'Twitter (X)', 'sharek-me' ),
			'linkedin-in' 		 => __( 'Linkedin', 'sharek-me' ),
			'pinterest'			 => __( 'Pinterest', 'sharek-me' ),
			'whatsapp'			 => __( 'Whatsapp', 'sharek-me' ),
			'telegram'			 => __( 'Telegram', 'sharek-me' ),
			'reddit'			 => __( 'Reddit', 'sharek-me' ),
			'facebook-messenger' => __( 'Facebook Messenger', 'sharek-me' ),
			'viber'				 => __( 'Viber', 'sharek-me' ),
			'flipboard'			 => __( 'Flipboard', 'sharek-me' ),
			'clone'			 => __( 'Copy Link', 'sharek-me' ),

		)
	)
);

add_settings_field( 
	'shrk-me-shortcode', 
	__( 'Enable Shortcode?', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_shortcode_field_callback' ), 
	'shrk-me-general-settings-page', 
	'shrk_me_general_section',
	array(
		'name' 	=> 'shrk_me_shortcode',
		'value' => get_option( 'shrk_me_shortcode' ),
	)
);

add_settings_field( 
	'shrk-me-posttypes', 
	__( 'Enable in Post Types', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_posttypes_fields_callback' ), 
	'shrk-me-general-settings-page', 
	'shrk_me_general_section',
	array(
		'name' 	=> 'shrk_me_posttype',
		'value' => get_option( 'shrk_me_posttype' ),
	)
);

