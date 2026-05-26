<?php
class ShareWave_Admin {

    public $icons_svg = [
        'facebook-f'         => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg>',
        'x-twitter'          => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M14.234 10.162 22.977 0h-2.072l-7.591 8.824L7.251 0H.258l9.168 13.343L.258 24H2.33l8.016-9.318L16.749 24h6.993zm-2.837 3.299-.929-1.329L3.076 1.56h3.182l5.965 8.532.929 1.329 7.754 11.09h-3.182z"/></svg>',
        'linkedin-in'        => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>',
        'pinterest'          => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z"/></svg>',
        'whatsapp'           => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>',
        'telegram'           => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg>',
        'envelope'           => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>',
        'reddit'             => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 0C5.373 0 0 5.373 0 12c0 3.314 1.343 6.314 3.515 8.485l-2.286 2.286C.775 23.225 1.097 24 1.738 24H12c6.627 0 12-5.373 12-12S18.627 0 12 0Zm4.388 3.199c1.104 0 1.999.895 1.999 1.999 0 1.105-.895 2-1.999 2-.946 0-1.739-.657-1.947-1.539v.002c-1.147.162-2.032 1.15-2.032 2.341v.007c1.776.067 3.4.567 4.686 1.363.473-.363 1.064-.58 1.707-.58 1.547 0 2.802 1.254 2.802 2.802 0 1.117-.655 2.081-1.601 2.531-.088 3.256-3.637 5.876-7.997 5.876-4.361 0-7.905-2.617-7.998-5.87-.954-.447-1.614-1.415-1.614-2.538 0-1.548 1.255-2.802 2.803-2.802.645 0 1.239.218 1.712.585 1.275-.79 2.881-1.291 4.64-1.365v-.01c0-1.663 1.263-3.034 2.88-3.207.188-.911.993-1.595 1.959-1.595Zm-8.085 8.376c-.784 0-1.459.78-1.506 1.797-.047 1.016.64 1.429 1.426 1.429.786 0 1.371-.369 1.418-1.385.047-1.017-.553-1.841-1.338-1.841Zm7.406 0c-.786 0-1.385.824-1.338 1.841.047 1.017.634 1.385 1.418 1.385.785 0 1.473-.413 1.426-1.429-.046-1.017-.721-1.797-1.506-1.797Zm-3.703 4.013c-.974 0-1.907.048-2.77.135-.147.015-.241.168-.183.305.483 1.154 1.622 1.964 2.953 1.964 1.33 0 2.47-.81 2.953-1.964.057-.137-.037-.29-.184-.305-.863-.087-1.795-.135-2.769-.135Z"/></svg>',
        'facebook-messenger' => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 0C5.24 0 0 4.952 0 11.64c0 3.499 1.434 6.521 3.769 8.61a.96.96 0 0 1 .323.683l.065 2.135a.96.96 0 0 0 1.347.85l2.381-1.053a.96.96 0 0 1 .641-.046A13 13 0 0 0 12 23.28c6.76 0 12-4.952 12-11.64S18.76 0 12 0m6.806 7.44c.522-.03.971.567.63 1.094l-4.178 6.457a.707.707 0 0 1-.977.208l-3.87-2.504a.44.44 0 0 0-.49.007l-4.363 3.01c-.637.438-1.415-.317-.995-.966l4.179-6.457a.706.706 0 0 1 .977-.21l3.87 2.505c.15.097.344.094.491-.007l4.362-3.008a.7.7 0 0 1 .364-.13"/></svg>',
        'viber'              => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M11.4 0C9.473.028 5.333.344 3.02 2.467 1.302 4.187.696 6.7.633 9.817.57 12.933.488 18.776 6.12 20.36h.003l-.004 2.416s-.037.977.61 1.177c.777.242 1.234-.5 1.98-1.302.407-.44.972-1.084 1.397-1.58 3.85.326 6.812-.416 7.15-.525.776-.252 5.176-.816 5.892-6.657.74-6.02-.36-9.83-2.34-11.546-.596-.55-3.006-2.3-8.375-2.323 0 0-.395-.025-1.037-.017zm.058 1.693c.545-.004.88.017.88.017 4.542.02 6.717 1.388 7.222 1.846 1.675 1.435 2.53 4.868 1.906 9.897v.002c-.604 4.878-4.174 5.184-4.832 5.395-.28.09-2.882.737-6.153.524 0 0-2.436 2.94-3.197 3.704-.12.12-.26.167-.352.144-.13-.033-.166-.188-.165-.414l.02-4.018c-4.762-1.32-4.485-6.292-4.43-8.895.054-2.604.543-4.738 1.996-6.173 1.96-1.773 5.474-2.018 7.11-2.03zm.38 2.602c-.167 0-.303.135-.304.302 0 .167.133.303.3.305 1.624.01 2.946.537 4.028 1.592 1.073 1.046 1.62 2.468 1.633 4.334.002.167.14.3.307.3.166-.002.3-.138.3-.304-.014-1.984-.618-3.596-1.816-4.764-1.19-1.16-2.692-1.753-4.447-1.765zm-3.96.695c-.19-.032-.4.005-.616.117l-.01.002c-.43.247-.816.562-1.146.932-.002.004-.006.004-.008.008-.267.323-.42.638-.46.948-.008.046-.01.093-.007.14 0 .136.022.27.065.4l.013.01c.135.48.473 1.276 1.205 2.604.42.768.903 1.5 1.446 2.186.27.344.56.673.87.984l.132.132c.31.308.64.6.984.87.686.543 1.418 1.027 2.186 1.447 1.328.733 2.126 1.07 2.604 1.206l.01.014c.13.042.265.064.402.063.046.002.092 0 .138-.008.31-.036.627-.19.948-.46.004 0 .003-.002.008-.005.37-.33.683-.72.93-1.148l.003-.01c.225-.432.15-.842-.18-1.12-.004 0-.698-.58-1.037-.83-.36-.255-.73-.492-1.113-.71-.51-.285-1.032-.106-1.248.174l-.447.564c-.23.283-.657.246-.657.246-3.12-.796-3.955-3.955-3.955-3.955s-.037-.426.248-.656l.563-.448c.277-.215.456-.737.17-1.248-.217-.383-.454-.756-.71-1.115-.25-.34-.826-1.033-.83-1.035-.137-.165-.31-.265-.502-.297zm4.49.88c-.158.002-.29.124-.3.282-.01.167.115.312.282.324 1.16.085 2.017.466 2.645 1.15.63.688.93 1.524.906 2.57-.002.168.13.306.3.31.166.003.305-.13.31-.297.025-1.175-.334-2.193-1.067-2.994-.74-.81-1.777-1.253-3.05-1.346h-.024zm.463 1.63c-.16.002-.29.127-.3.287-.008.167.12.31.288.32.523.028.875.175 1.113.422.24.245.388.62.416 1.164.01.167.15.295.318.287.167-.008.295-.15.287-.317-.03-.644-.215-1.178-.58-1.557-.367-.378-.893-.574-1.52-.607h-.018z"/></svg>',
        'flipboard'          => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M0 0v24h24V0H0zm19.2 9.6h-4.8v4.8H9.6v4.8H4.8V4.8h14.4v4.8z"/></svg>',
        'clone'              => '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 1H4C2.9 1 2 1.9 2 3v14h2V3h12V1zm3 4H8C6.9 5 6 5.9 6 7v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg>',
    ];

    private function get_icon( $platform_key ) {
        return isset( $this->icons_svg[ $platform_key ] ) ? $this->icons_svg[ $platform_key ] : '';
    }

    public function sharewave_init() {
        add_action('admin_menu', [$this, 'sharewave_register_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'sharewave_enqueue_admin_assets']);
        add_action('admin_init', [$this, 'sharewave_add_settings_section']);
        add_action('admin_init', [$this, 'sharewave_add_settings_fields']);
        add_action('admin_init', [$this, 'sharewave_save_settings']);
        add_action('admin_enqueue_scripts', [$this, 'sharewave_codemirror_enqueue_scripts']);
    }

    public function sharewave_register_admin_menu() {
        add_menu_page(
            __('ShareWave', 'sharek-me'),
            __('ShareWave', 'sharek-me'),
            'manage_options',
            'sharewave',
            [$this, 'sharewave_display_admin_page'],
            SHRWAVE_URL . 'admin/assets/img/logo.svg',
            90
        );
        add_submenu_page('sharewave', __('Settings', 'sharek-me'), __('Settings', 'sharek-me'), 'manage_options', 'sharewave', [$this, 'sharewave_display_admin_page']);
        add_submenu_page('sharewave', __('Instructions', 'sharek-me'), __('Instructions', 'sharek-me'), 'manage_options', 'sharewave-instructions', [$this, 'sharewave_display_instructions_page']);
    }

    public function sharewave_enqueue_admin_assets() {
        global $pagenow;
        if ($pagenow === 'admin.php' && isset($_GET['page'])) {
            $current_page = sanitize_text_field($_GET['page']);
            $allowed_pages = ['sharewave', 'sharewave-instructions'];
            if (in_array($current_page, $allowed_pages)) {

                wp_enqueue_style('shrk-wv-admin-spectrum', SHRWAVE_URL . 'admin/assets/css/spectrum.min.css', [], SHRWAVE_VERSION);
                wp_enqueue_style('shrk-wv-admin-style', SHRWAVE_URL . 'admin/assets/css/admin-style.css', [], SHRWAVE_VERSION);

                wp_enqueue_script('shrk-wv-admin-spectrum', SHRWAVE_URL . 'admin/assets/js/spectrum.min.js', ['jquery'], SHRWAVE_VERSION, true);
                wp_enqueue_script('jquery-ui-sortable');
                wp_enqueue_script('shrk-wv-admin-script', SHRWAVE_URL . 'admin/assets/js/admin-script.js', ['jquery', 'jquery-ui-sortable'], SHRWAVE_VERSION, true);
            }
        }
    }

    public function sharewave_sanitize_array( $input ) {
        return is_array($input) ? array_map('sanitize_text_field', $input) : array();
    }

    public function sharewave_codemirror_enqueue_scripts() {
        global $pagenow;
        if ($pagenow === 'admin.php' && isset($_GET['page'])) {
            $current_page = sanitize_text_field($_GET['page']);
            $allowed_pages = ['sharewave', 'sharewave-instructions'];
            if (in_array($current_page, $allowed_pages)) {
                $cm_settings['codeEditor'] = wp_enqueue_code_editor(array('type' => 'text/css'));
                wp_localize_script('jquery', 'cm_settings', $cm_settings);
                wp_enqueue_script('wp-theme-plugin-editor');
                wp_enqueue_style('wp-codemirror');
            }
        }
    }

    public function sharewave_display_admin_page() {
        require_once SHRWAVE_PATH . 'admin/partials/admin-settings-display.php';
    }

    public function sharewave_display_instructions_page() {
        require_once SHRWAVE_PATH . 'admin/partials/admin-instructions-display.php';
    }

    public function sharewave_add_settings_section() {
        add_settings_section('sharewave_general_section', __('General Settings', 'sharek-me'), array($this, 'sharewave_general_section_callback'), 'shrk-wv-general-settings-page');
        add_settings_section('sharewave_style_section', __('Style Settings', 'sharek-me'), array($this, 'sharewave_style_section_callback'), 'shrk-wv-style-settings-page');
        add_settings_section('sharewave_advanced_section', __('Advance Settings', 'sharek-me'), array($this, 'sharewave_advanced_section_callback'), 'shrk-wv-advanced-settings-page');
    }

    public function sharewave_add_settings_fields() {
        require_once SHRWAVE_PATH . 'admin/partials/settings/general/general-settings.php';
        require_once SHRWAVE_PATH . 'admin/partials/settings/style/style-settings.php';
        require_once SHRWAVE_PATH . 'admin/partials/settings/advanced/advanced-settings.php';
    }

    public function sharewave_save_settings() {
        require_once SHRWAVE_PATH . 'admin/partials/settings/general/register-general-settings.php';
        require_once SHRWAVE_PATH . 'admin/partials/settings/style/register-style-settings.php';
        require_once SHRWAVE_PATH . 'admin/partials/settings/advanced/register-advanced-settings.php';
    }

    public function sharewave_general_section_callback() {
        echo esc_html__('control your share icons you want to show', 'sharek-me');
    }
    public function sharewave_style_section_callback() {
        echo esc_html__('customize your share icons using these style settings', 'sharek-me');
    }
    public function sharewave_advanced_section_callback() {
        echo esc_html__('more advanced settings of your share icons', 'sharek-me');
    }

    /* General Settings Methods */

    public function sharewave_markup_platforms_fields_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : '';
        ?>
        <fieldset class="shrk-wv-options">
            <?php foreach ($options as $option_key => $option_label) { ?>
                <div class="shrk-wv-box">
                    <span class="shrk-wv-platform-icon platform-<?php echo esc_attr($option_key); ?>">
                        <?php echo $this->get_icon($option_key); ?>
                    </span>
                    <label class="switch">
                        <input type="checkbox" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($option_key); ?>" <?php echo is_array($value) && in_array($option_key, $value) ? 'checked' : ''; ?>>
                        <span class="slider"></span>
                    </label>
                    <span class="shrk-wv-label"><?php echo esc_html($option_label); ?></span>
                </div>
            <?php } ?>
        </fieldset>
        <?php
    }

    public function sharewave_markup_shortcode_field_callback( $args ) {
        if (!is_array($args)) return null;

        $name  = isset($args['name'])  ? $args['name']  : '';
        $value = isset($args['value']) ? $args['value'] : '';
        ?>
        <fieldset class="shrk-wv-shortcode">
            <div class="shrk-wv-box">
                <label class="switch">
                    <input type="checkbox" name="<?php echo esc_attr($name); ?>" <?php echo checked($value, 'on', true); ?>>
                    <span class="slider"></span>
                </label>
                <span class="post-type-label"><?php echo esc_html__('Yes', 'sharek-me'); ?></span>
            </div>
            <div class="shrk-wv-box">
                <?php
                echo wp_kses_post(sprintf(
                    /* translators: %s is the a link */
                    __('Read more how to fire  <a href="%s" target="_blank">Shortcode</a>.', 'sharek-me'),
                    esc_url('admin.php?page=sharewave-instructions')
                ));
                ?>
            </div>
        </fieldset>
        <?php
    }

    public function sharewave_markup_posttypes_fields_callback( $args ) {
        if (!is_array($args)) return null;

        $post_types = get_post_types(array('public' => true), 'names', 'and');
        $name  = isset($args['name'])  ? $args['name']  : '';
        $value = isset($args['value']) && is_array($args['value']) ? $args['value'] : '';

        if ($post_types) { ?>
            <fieldset class="shrk-wv-posttypes">
                <?php foreach ($post_types as $post_type) {
                    $checked = (is_array($value) && in_array($post_type, $value)) ? 'checked' : '';
                    ?>
                    <div class="shrk-wv-box sharewave-postype-<?php echo esc_attr($post_type); ?>">
                        <label class="switch">
                            <input type="checkbox" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($post_type); ?>" <?php echo esc_attr($checked); ?>>
                            <span class="slider"></span>
                        </label>
                        <span class="post-type-label"><?php echo esc_html(ucwords($post_type)); ?></span>
                    </div>
                <?php } ?>
            </fieldset>
        <?php }
    }

    /* Style Settings Methods */

    public function sharewave_markup_button_design_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();
        $sharewave_platforms_enabled = get_option('sharewave_platforms_enabled');
        ?>
        <fieldset class="shrk-wv-radio">
            <?php
            if (isset($sharewave_platforms_enabled) && !empty($sharewave_platforms_enabled)) {
                foreach ($options as $option_key => $option_label) { ?>
                    <div class="shr_wv-buttons <?php echo esc_attr($option_key); ?>">
                        <input type="radio" id="design_<?php echo esc_attr($option_key); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($option_key); ?>" <?php checked($option_key, $value, true); ?>>
                        <label for="design_<?php echo esc_attr($option_key); ?>">
                            <span></span>
                            <?php echo esc_html($option_label); ?>
                        </label>
                        <ul class="icons">
                            <?php foreach ($sharewave_platforms_enabled as $platform) { ?>
                                <li class="icon platform-<?php echo esc_attr($platform); ?>">
                                    <?php echo $this->get_icon($platform); ?>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                <?php }
            } else {
                echo esc_html__('You dont enabled any of social media platform form General Section', 'sharek-me');
            }
            ?>
        </fieldset>
        <?php
    }

    public function sharewave_markup_button_color_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();
        ?>
        <fieldset class="shrk-wv-select">
            <select id="<?php echo esc_attr($name); ?>" name="<?php echo esc_attr($name); ?>">
                <?php foreach ($options as $option_key => $option_label) { ?>
                    <option value="<?php echo esc_attr($option_key); ?>" <?php selected($option_key, $value); ?>><?php echo esc_html($option_label); ?></option>
                <?php } ?>
            </select>
        </fieldset>
        <?php
    }

    public function sharewave_markup_button_custom_color_callback() {
        $custom_color = get_option('sharewave_button_custom_color', '#e60023');
        ?>
        <input type="color" id="sharewave_button_custom_color" class="wp-color-picker" name="sharewave_button_custom_color" value="<?php echo esc_attr($custom_color); ?>" />
        <?php
    }

    public function sharewave_markup_button_placement_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();
        ?>
        <fieldset class="shrk-wv-radio">
            <?php foreach ($options as $option_key => $option_label) { ?>
                <div class="shrk-wv-buttons <?php echo esc_attr($option_key); ?>">
                    <input type="radio" id="placement_<?php echo esc_attr($option_key); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($option_key); ?>" <?php checked($option_key, $value, true); ?>>
                    <label for="placement_<?php echo esc_attr($option_key); ?>">
                        <span></span>
                        <?php echo esc_html($option_label); ?>
                    </label>
                </div>
            <?php } ?>
        </fieldset>
        <p class="description" style="margin-top: 8px; color: #666; font-size: 13px;">
            <?php esc_html_e( 'Note: "After Content" works on single posts and pages only. For site-wide display, choose Floating Right or Floating Left.', 'sharek-me' ); ?>
        </p>
        <?php
    }

    public function sharewave_markup_mobile_view_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();
        ?>
        <fieldset class="shrk-wv-radio">
            <?php foreach ($options as $option_key => $option_label) { ?>
                <div class="shrk-wv-buttons <?php echo esc_attr($option_key); ?>">
                    <input type="radio" id="placement_<?php echo esc_attr($option_key); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr($option_key); ?>" <?php checked($option_key, $value, true); ?>>
                    <label for="placement_<?php echo esc_attr($option_key); ?>">
                        <span></span>
                        <?php echo esc_html($option_label); ?>
                    </label>
                </div>
            <?php } ?>
        </fieldset>
        <?php
    }

    public function sharewave_markup_button_animation_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $value   = isset($args['value'])   ? $args['value']   : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();
        ?>
        <fieldset class="shrk-wv-select">
            <select id="<?php echo esc_attr($name); ?>" name="<?php echo esc_attr($name); ?>">
                <?php foreach ($options as $option_key => $option_label) { ?>
                    <option value="<?php echo esc_attr($option_key); ?>" <?php selected($option_key, $value); ?>><?php echo esc_html($option_label); ?></option>
                <?php } ?>
            </select>
        </fieldset>
        <?php
    }

    public function sharewave_markup_space_between_button_callback() {
        $space_between = get_option('sharewave_space_between_buttons', '5');
        ?>
        <input type="number" id="sharewave_space_between_buttons" name="sharewave_space_between_buttons" value="<?php echo esc_attr($space_between); ?>" />
        <?php
    }

    public function sharewave_markup_show_more_button_after_callback() {
        $show_more_button = get_option('sharewave_show_more_button_after', '5');
        ?>
        <input type="number" id="sharewave_show_more_button_after" name="sharewave_show_more_button_after" value="<?php echo esc_attr($show_more_button); ?>" />
        <?php
    }

    /* Advanced Settings Methods */

    public function sharewave_markup_platforms_order_callback( $args ) {
        if (!is_array($args)) return null;

        $name    = isset($args['name'])    ? $args['name']    : '';
        $options = isset($args['options']) && is_array($args['options']) ? $args['options'] : array();

        echo '<div class="shr_wv-buttons ' . esc_attr(get_option('sharewave_button_design', 'radio-button')) . '">';
        echo '<ul id="shrk-wv-sortable-platforms" class="icons">';
        foreach ($options as $option) { ?>
            <li class="icon platform-<?php echo esc_attr($option); ?>" data-value="<?php echo esc_attr($option); ?>">
                <?php echo $this->get_icon($option); ?>
                <input type="hidden" name="<?php echo esc_attr($name); ?>[]" value="<?php echo esc_attr($option); ?>">
            </li>
        <?php }
        echo '</ul>';
        echo '</div>';
    }

    public function sharewave_markup_custom_css_field_callback() { ?>
        <textarea id="sharewave_custom_css" name="sharewave_custom_css" cols="80" rows="10"><?php echo esc_html(get_option('sharewave_custom_css')); ?></textarea>
        <?php
    }
}