<?php

class Shrk_Me_Admin {
    public function shrk_me_init() {
        // Register menu for the panel.
        add_action('admin_menu', [$this, 'shrk_me_register_admin_menu']);
        
        // Load admin CSS و JS files.
        add_action('admin_enqueue_scripts', [$this, 'shrk_me_enqueue_admin_assets']);

        // Add some plugin settings
        add_action('admin_init', [$this, 'shrk_me_add_settings_section']);
        
        add_action('admin_init', [$this, 'shrk_me_add_settings_fields']);
        
        add_action('admin_init', [$this, 'shrk_me_save_settings']);

        add_action( 'admin_enqueue_scripts', [$this, 'shrk_me_codemirror_enqueue_scripts'] );
    }	

    public function shrk_me_register_admin_menu() {
        add_menu_page(
            __('Sharek Me', 'sharek-me'),
            __('Sharek Me', 'sharek-me'),
            'manage_options',
            'sharek-me',
            [$this, 'shrk_me_display_admin_page'],
            SHRKME_URL . 'admin/assets/img/logo.svg',
            90
        );

		add_submenu_page(
			'sharek-me',
			__( 'Settings', 'sharek-me' ),
			__( 'Settings', 'sharek-me' ),
			'manage_options',
			'sharek-me',
			[$this, 'shrk_me_display_admin_page']
		);

		add_submenu_page(
			'sharek-me',
			__( 'Instructions', 'sharek-me' ),
			__( 'Instructions', 'sharek-me' ),
			'manage_options',
			'sharek-me-instructions',
			[$this, 'shrk_me_display_instructions_page']
		);
    }

    public function shrk_me_enqueue_admin_assets($hook_suffix) {
        // Verify that files are only loaded on the plugin page.
		if (in_array($hook_suffix, ['toplevel_page_sharek-me', 'sharek-me_page_sharek-me-instructions'])) {
            // Load admin CSS files.
            
            wp_enqueue_style(
                'shrk-me-admin-fontawesome', // ID
                SHRKME_URL . 'admin/assets/css/fontawesome/all.min.css', // file path
                [],
                SHRKME_VERSION // plugin version
            );

            wp_enqueue_style(
                'shrk-me-admin-spectrum', // ID
                SHRKME_URL . 'admin/assets/css/spectrum.min.css', // file path
                [],
                SHRKME_VERSION // plugin version
            );

            wp_enqueue_style(
                'shrk-me-admin-style', // ID
                SHRKME_URL . 'admin/assets/css/admin-style.css', // file path
                [],
                SHRKME_VERSION // plugin version
            );
            
            // load JS.

            wp_enqueue_script(
                'shrk-me-admin-spectrum', // ID
                SHRKME_URL . 'admin/assets/js/spectrum.min.js', // file path
                ['jquery'], // dependencies
                SHRKME_VERSION, // plugin version
                true // load in the footer?
            );            

			wp_enqueue_script( 'jquery-ui-sortable' );
            wp_enqueue_script(
                'shrk-me-admin-script', // ID
                SHRKME_URL . 'admin/assets/js/admin-script.js', // file path
                ['jquery', 'jquery-ui-sortable'], // dependencies
                SHRKME_VERSION, // plugin version
                true // load in the footer?
            );

        }
    } 

	public function shrk_me_sanitize_array( $input ) {
		return is_array( $input ) ? array_map( 'sanitize_text_field', $input ) : array();
	}
		
    /**
     * Enqueue CodeMirror editor for plugin
     */
    public function shrk_me_codemirror_enqueue_scripts() {
        
        $cm_settings['codeEditor'] = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
        wp_localize_script( 'jquery', 'cm_settings', $cm_settings );
        wp_enqueue_script( 'wp-theme-plugin-editor' );
        wp_enqueue_style(' wp-codemirror' );

    }

    public function shrk_me_display_admin_page() {
        require_once SHRKME_PATH . 'admin/partials/admin-settings-display.php';
    }

    public function shrk_me_display_instructions_page() {
        require_once SHRKME_PATH . 'admin/partials/admin-instructions-display.php';
    }

    /**
     * Add Settings sections for plugin options
     */
    public function shrk_me_add_settings_section(){
        add_settings_section( 
            'shrk_me_general_section', 
            __( 'General Settings', 'sharek-me' ), 
            array( $this, 'shrk_me_general_section_callback' ), 
            'shrk-me-general-settings-page' 
        );

        add_settings_section( 
            'shrk_me_style_section', 
            __( 'Style Settings', 'sharek-me' ), 
            array( $this, 'shrk_me_style_section_callback' ), 
            'shrk-me-style-settings-page' 
        );

        add_settings_section( 
            'shrk_me_advanced_section', 
            __( 'Advance Settings', 'sharek-me' ), 
            array( $this, 'shrk_me_advanced_section_callback' ), 
            'shrk-me-advanced-settings-page' 
        );
    }

    /**
     * Add Settings fields to sections for plugin options
     */
    public function shrk_me_add_settings_fields(){

        // Settings of general section
        require_once SHRKME_PATH . 'admin/partials/settings/general/general-settings.php';

        // Settings of style section
        require_once SHRKME_PATH . 'admin/partials/settings/style/style-settings.php';

        // Settings of advanced section
        require_once SHRKME_PATH . 'admin/partials/settings/advanced/advanced-settings.php';
    }

    /**
     * Save Settings for plugin options
     */
    public function shrk_me_save_settings(){

			// save Settings of general section
			require_once SHRKME_PATH . 'admin/partials/settings/general/register-general-settings.php';

			// save Settings of style section
			require_once SHRKME_PATH . 'admin/partials/settings/style/register-style-settings.php';

			// save Settings of advanced section
			require_once SHRKME_PATH . 'admin/partials/settings/advanced/register-advanced-settings.php';
    }

    // Sections markups
    public function shrk_me_general_section_callback(){
        echo esc_html__( 'control your share icons you want to show', 'sharek-me' );
    }
    public function shrk_me_style_section_callback(){
        echo esc_html__( 'customize your share icons using these style settings', 'sharek-me' );
    }
    public function shrk_me_advanced_section_callback(){
        echo esc_html__( 'more advanced settings of your share icons', 'sharek-me' );
    }

	
	/*
		* General Settings Methods
	*/

	public function shrk_me_markup_platforms_fields_callback( $args ){

		if ( !is_array( $args) ) {
			return null;
		}

		$name = ( isset( $args[ 'name' ] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args[ 'value' ] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : '';
		?>
		<fieldset class="shrk-me-options">
			<?php foreach ($options as $option_key => $option_label) { ?>
				<div class="shrk-me-box">
					<?php if($option_key == 'clone'): ?>
						<i class="fa-regular fa-<?php echo esc_attr($option_key); ?>"></i>
					<?php else: ?>
						<i class="fa-brands fa-<?php echo esc_attr($option_key); ?>"></i>
					<?php endif; ?>	
					<label class="switch">
						<input type="checkbox" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($option_key); ?>" <?php echo is_array($value) && in_array($option_key, $value) ? 'checked' : ''; ?>>
						<span class="slider"></span>
					</label>
					<span class="shrk-me-label"><?php echo esc_html($option_label); ?></span>
				</div>
			<?php } ?>
		</fieldset>	
		<?php 

	}

	public function shrk_me_markup_shortcode_field_callback( $args ){

		if (!is_array($args)) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ]  : '';
		
		?>

			<fieldset class="shrk-me-shortcode">
				<div class="shrk-me-box">
					<label class="switch">
						<input type="checkbox" name="<?php echo esc_attr($name); ?>" <?php echo checked($value, 'on', true ); ?>>
						<span class="slider"></span>
					</label>
					<span class="post-type-label"><?php echo esc_html__( 'Yes', 'sharek-me' ); ?></span>
				</div>
				<div class="shrk-me-box">
					<?php 
					echo wp_kses_post( 
						sprintf( 
							/* translators: %s is the a link */
							__( 'Read more how to fire  <a href="%s" target="_blank">Shortcode</a>.', 'sharek-me' ), 
							esc_url('admin.php?page=sharek-me-instructions')
						) 
					);
					?>
				</div>
			</fieldset>


		<?php
	}

	public function shrk_me_markup_posttypes_fields_callback( $args ){

		if (!is_array($args)) {
			return null;
		}
		$post_args = array(
			'public'   => true
		);
			
		$output = 'names';
		$operator = 'and';
		$post_types = get_post_types( $post_args, $output, $operator );

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) && is_array( $args['value'] ) ) ? $args[ 'value' ]  : '';		 
		
		
		if ( $post_types ) { ?>

			<fieldset class="shrk-me-posttypes">

				<?php 
				foreach ($post_types as $post_type) { 
					$checked = ( is_array( $value ) && in_array( $post_type, $value )  ) ? 'checked' : '';
					?>
					<div class="shrk-me-box sharek-me-postype-<?php echo esc_attr( $post_type ); ?>" class="post-type-item">
						<label class="switch">
							<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( $post_type ); ?>" <?php echo esc_attr( $checked ); ?>>
							<span class="slider"></span>
						</label>
						<span class="post-type-label"><?php echo esc_html( ucwords( $post_type ) ); ?></span>
					</div>
				<?php }
				?> 
			</fieldset>


			<?php 
		}
	}

	
	/*
		* Style Settings Methods
	*/
	public function shrk_me_markup_button_design_callback( $args ){

		if ( ! is_array( $args ) ) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		$shrk_me_platforms_enabled = get_option( 'shrk_me_platforms_enabled' );
		?>
		<fieldset class="shrk-me-radio">
				<?php
				if (isset($shrk_me_platforms_enabled) && !empty($shrk_me_platforms_enabled)) {
					foreach ($options as $option_key => $option_label) { ?>
						<div class="shrk_me-buttons <?php echo esc_attr( $option_key ); ?>">
							<input type="radio" id="design_<?php echo esc_attr( $option_key ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $option_key ); ?>" <?php checked( $option_key, $value, true ); ?>>
							<label for="design_<?php echo esc_attr( $option_key ); ?>">
								<span></span>
								<?php echo esc_html( $option_label ); ?>
							</label>
							<ul class="icons">
								<?php 
									foreach ($shrk_me_platforms_enabled as $platform) { ?>
										<li class="icon">
											<?php if($platform == 'clone'): ?>
												<i class="fa-regular fa-<?php echo esc_attr( $platform ); ?>"></i>
											<?php else: ?>
												<i class="fa-brands fa-<?php echo esc_attr( $platform ); ?>"></i>
											<?php endif; ?>	
										</li>
									<?php
									}
								?>
							</ul>
						</div>
					<?php }
				}else{
					echo esc_html__( 'You dont enabled any of social media platform form General Section', 'sharek-me' );
				}

				?>	 		
		</fieldset>

		<?php 
		
	}

	public function shrk_me_markup_button_color_callback( $args ){

		if (!is_array($args)) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		?>
		<fieldset class="shrk-me-select">
			<select id="<?php echo esc_attr( $name ) ?>" name="<?php echo esc_attr( $name ) ?>">
				<?php 
				foreach ($options as $option_key => $option_label) { ?>
					<option value="<?php echo esc_attr( $option_key ); ?>" <?php selected( $option_key, $value ); ?> > <?php echo esc_html( $option_label ); ?> </option>
				<?php }
				?>
			</select>
		</fieldset>

		<?php 
	
	}

	public function shrk_me_markup_button_custom_color_callback() {

		$custom_color = get_option('shrk_me_button_custom_color', '#e60023');
		?>
		<input type="color" id="shrk_me_button_custom_color" class="wp-color-picker" name="shrk_me_button_custom_color" value="<?php echo esc_attr( $custom_color ); ?>" />

		<?php
	}

	public function shrk_me_markup_button_placement_callback( $args ){

		if ( ! is_array( $args ) ) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		?>
		<fieldset class="shrk-me-radio">
				<?php 
				foreach ($options as $option_key => $option_label) { ?>
					<div class="hgs-buttons <?php echo esc_attr( $option_key ); ?>">
						<input type="radio" id="placement_<?php echo esc_attr( $option_key ); ?>" name="<?php echo esc_attr( $name ) ?>" value="<?php echo esc_attr( $option_key ); ?>" <?php checked( $option_key, $value, true ); ?>>
						<label for="placement_<?php echo esc_attr( $option_key ); ?>">
							<span></span>
							<?php echo esc_html( $option_label ); ?>
						</label>
					</div>
				<?php }
				?>	 		
		</fieldset>
		<?php 
	
	}

	public function shrk_me_markup_mobile_view_callback( $args ){

		if ( ! is_array( $args ) ) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		?>
		<fieldset class="shrk-me-radio">
				<?php 
				foreach ($options as $option_key => $option_label) { ?>
					<div class="hgs-buttons <?php echo esc_attr( $option_key ); ?>">
						<input type="radio" id="placement_<?php echo esc_attr( $option_key ); ?>" name="<?php echo esc_attr( $name ) ?>" value="<?php echo esc_attr( $option_key ); ?>" <?php checked( $option_key, $value, true ); ?>>
						<label for="placement_<?php echo esc_attr( $option_key ); ?>">
							<span></span>
							<?php echo esc_html( $option_label ); ?>
						</label>
					</div>
				<?php }
				?>	 		
		</fieldset>
		<?php 
	
	}
	
	public function shrk_me_markup_button_animation_callback( $args ){

		if (!is_array($args)) {
			return null;
		}

		$name = ( isset( $args['name'] ) ) ? $args[ 'name' ] : '';
		$value = ( isset( $args['value'] ) ) ? $args[ 'value' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		?>
		<fieldset class="shrk-me-select">
			<select id="<?php echo esc_attr( $name ) ?>" name="<?php echo esc_attr( $name ) ?>">
				<?php 
				foreach ($options as $option_key => $option_label) { ?>
					<option value="<?php echo esc_attr( $option_key ); ?>" <?php selected( $option_key, $value ); ?> > <?php echo esc_html( $option_label ); ?> </option>
				<?php }
				?>
			</select>					
		</fieldset>

		<?php 
		
	}

	public function shrk_me_markup_space_between_button_callback() {

		$space_between = get_option('shrk_me_space_between_buttons', '5');
		?>
		<input type="number" id="shrk_me_space_between_buttons" name="shrk_me_space_between_buttons" value="<?php echo esc_attr( $space_between ); ?>" />
		<?php
	}

	public function shrk_me_markup_show_more_button_after_callback() {

		$show_more_button = get_option('shrk_me_show_more_button_after', '5');
		?>
		<input type="number" id="shrk_me_show_more_button_after" name="shrk_me_show_more_button_after" value="<?php echo esc_attr( $show_more_button ); ?>" />
		<?php
	}		
	/*
		* Advanced Settings Methods
	*/

	public function shrk_me_markup_platforms_order_callback( $args ){

		if ( ! is_array( $args ) ) {
			return null;
		}

		$name = ( isset( $args[ 'name' ] ) ) ? $args[ 'name' ] : '';
		$options = ( isset( $args['options'] ) && is_array( $args['options'] ) ) ? $args[ 'options' ] : array();
		
		echo '<div class="shrk_me-buttons '. esc_attr( get_option('shrk_me_button_design', 'radio-button') ) .'">';
		echo '<ul id="shrk-me-sortable-platforms" class="icons">';
		foreach ($options as $option ) { ?>

			<li class="icon" data-value="<?php echo esc_attr( $option ) ?>">
				<?php if($option == 'clone'): ?>
					<i class="fa-regular fa-<?php echo esc_attr( $option ) ?>"></i>
				<?php else: ?>
					<i class="fa-brands fa-<?php echo esc_attr( $option ) ?>"></i>
				<?php endif; ?>
				<input type="hidden" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($option); ?>">
			</li>
		<?php
		}
		echo '</ul>';
		echo '</div>';

		
	}
	
	public function shrk_me_markup_custom_css_field_callback(){ ?>
		<textarea id="shrk_me_custom_css" name="shrk_me_custom_css" cols="80" rows="10"><?php echo esc_html( get_option( 'shrk_me_custom_css' ) ); ?></textarea>
		<?php 
	}

}


