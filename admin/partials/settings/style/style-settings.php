<?php 


// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}


add_settings_field( 
	'sharek-me-button-design', 
	__( 'Buttons Design', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_design_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section',
	array(
		'name' => 'shrk_me_button_design',
		'value' => get_option( 'shrk_me_button_design', 'radio-button' ),
		'options' => array(
			'radio-button' => __( 'Radio Buttons', 'sharek-me' ),
			'rounded-button' => __( 'Rounded Buttons', 'sharek-me' ),
			'square-button' => __( 'Square Buttons', 'sharek-me' ),
		)
	)
);	

add_settings_field( 
	'shrk-me-button-placement', 
	__( 'Buttons Placement', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_placement_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section',
	array(
		'name' => 'shrk_me_button_placement',
		'value' => get_option( 'shrk_me_button_placement', 'after-content' ),
		'options' => array(
			'after-content' => __( 'After Content', 'sharek-me' ),
			'floating-right' => __( 'Floating Right', 'sharek-me' ),
			'floating-left' => __( 'Floating Left', 'sharek-me' ),
		)
	)
);	

add_settings_field( 
	'shrk-me-mobile-view', 
	__( 'Mobile View', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_mobile_view_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section',
	array(
		'name' => 'shrk_me_mobile_view',
		'value' => get_option( 'shrk_me_mobile_view', 'normal-view' ),
		'options' => array(
			'normal-view' => __( 'Normal view', 'sharek-me' ),
			'bottom-bar' => __( 'Bottom bar', 'sharek-me' ),
		)
	)
);

add_settings_field( 
	'shrk-me-button-color', 
	__( 'Buttons Color', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_color_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section',
	array(
		'name' => 'shrk_me_button_color',
		'value' => get_option( 'shrk_me_button_color', 'color-original' ),
		'options' => array(
			'color-original' => __( 'Original Color', 'sharek-me' ),
			'color-custom' => __( 'Custom Color', 'sharek-me' )
		)
	)
);

add_settings_field( 
	'shrk-me-button-custom-color', 
	__( 'Buttons Custom Color', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_custom_color_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section'
);

add_settings_field( 
	'shrk-me-button-animation', 
	__( 'Buttons Animation', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_animation_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section',
	array(
		'name' => 'shrk_me_button_animation',
		'value' => get_option( 'shrk_me_button_animation', 'no-animation' ),
		'options' => array(
			'no-animation'		=> __( 'No Animation', 'sharek-me' ),
			'pulse-animation'		=> __( 'Pulse Animation', 'sharek-me' ),
			'shake-animation' 		=> __( 'Shake Animation', 'sharek-me' ),
			'bounce-animation' 		=> __( 'Bounce Animation', 'sharek-me' ),
			'swing-animation' 		=> __( 'Swing Animation', 'sharek-me' ),
			'wobble-animation' 		=> __( 'Wobble Animation', 'sharek-me' ),
			'flip-animation' 		=> __( 'Flip Animation', 'sharek-me' ),
			'zoom-animation' 		=> __( 'Zoom Animation', 'sharek-me' ),
			'heartbeat-animation' 	=> __( 'Heartbeat Animation', 'sharek-me' ),
			'fade-in-out' 			=> __( 'Fade In and Out', 'sharek-me' ),
		)
	)
);

add_settings_field( 
	'shrk-me-button-custom-color', 
	__( 'Custom Color', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_button_custom_color_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section'
);

add_settings_field( 
	'shrk-me-space-between-button', 
	__( 'Space Between Buttons', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_space_between_button_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section'
);

add_settings_field( 
	'shrk-me-more-button-after', 
	__( 'Show "More" Button After', 'sharek-me' ), 
	array( $this, 'shrk_me_markup_show_more_button_after_callback' ), 
	'shrk-me-style-settings-page', 
	'shrk_me_style_section'
);