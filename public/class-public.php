<?php
class ShareWave_Public {

    public $platforms = [
        'facebook-f'         => 'https://www.facebook.com/sharer/sharer.php?u=',
        'x-twitter'          => 'https://x.com/intent/tweet?url=',
        'pinterest'          => 'https://pinterest.com/pin/create/button/?url=',
        'linkedin-in'        => 'https://www.linkedin.com/sharing/share-offsite/?url=',   
        'whatsapp'           => 'https://api.whatsapp.com/send?text=',
        'telegram'           => 'https://t.me/share/url?url=',
        'envelope'           => 'mailto:?subject=',
        'reddit'             => 'https://www.reddit.com/submit?url=',
        'facebook-messenger' => 'https://m.me/?link=',
        'viber'              => 'viber://forward?text=',
        'flipboard'          => 'https://share.flipboard.com/bookmarklet/popout?url=',
        'clone'              => '',
    ];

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


    public function sharewave_init() {
        add_action('wp_enqueue_scripts', [$this, 'sharewave_enqueue_scripts']);

        if ('on' === get_option('sharewave_shortcode')) {
            add_shortcode('sharewave', [$this, 'sharewave_shortcode']);
            add_shortcode('sharek_me', [$this, 'sharewave_shortcode']);
            return;
        }

        if ('after-content' === get_option('sharewave_button_placement', 'after-content')) {
            add_filter('the_content', [$this, 'sharewave_show_sharing_buttons']);
        } else {
            add_action('wp_footer', [$this, 'sharewave_render_floating_buttons']);
        }
    }

    public function sharewave_enqueue_scripts() {
        wp_enqueue_style('shrk-wv-style', SHRWAVE_URL . 'public/assets/css/style.css', [], SHRWAVE_VERSION);
        wp_enqueue_script('shrk-wv-script', SHRWAVE_URL . 'public/assets/js/script.js', [], SHRWAVE_VERSION, true);

        $spacing = absint(get_option('sharewave_space_between_buttons', 5));
        $color   = 'color-custom' === get_option('sharewave_button_color')
            ? sanitize_hex_color(get_option('sharewave_button_custom_color'))
            : '';
        $controls = '.shr_wv-buttons .icons .icon a, .shr_wv-buttons .icons .icon .sharewave-copy';
        $custom_styles = ".shr_wv-buttons .icons, .shr_wv-buttons .more-icons { gap: {$spacing}px !important; }";
        if ($color) {
            $custom_styles .= "$controls { background-color: {$color} !important; }";
        }
        $custom_styles .= "\n" . esc_html(get_option('sharewave_custom_css'));
        wp_add_inline_style('shrk-wv-style', $custom_styles);

        wp_localize_script('shrk-wv-script', 'sharewaveLabels', [
            'copied' => __('Link copied', 'sharek-me'),
            'copyFailed' => __('Could not copy the link', 'sharek-me'),
        ]);
    }

    private function get_platform_names() {
        return [
            'facebook-f' => __('Facebook', 'sharek-me'),
            'x-twitter' => __('Twitter (X)', 'sharek-me'),
            'pinterest' => __('Pinterest', 'sharek-me'),
            'linkedin-in' => __('Linkedin', 'sharek-me'),
            'whatsapp' => __('Whatsapp', 'sharek-me'),
            'telegram' => __('Telegram', 'sharek-me'),
            'envelope' => __('Email', 'sharek-me'),
            'reddit' => __('Reddit', 'sharek-me'),
            'facebook-messenger' => __('Facebook Messenger', 'sharek-me'),
            'viber' => __('Viber', 'sharek-me'),
            'flipboard' => __('Flipboard', 'sharek-me'),
            'clone' => __('Copy Link', 'sharek-me'),
        ];
    }

    /**
     * Render one named control. Only the Viber control may use its app scheme.
     */
    private function build_li($key, $target, $page_url, $name) {
        $icon = '<span aria-hidden="true">' . $this->icons_svg[$key] . '</span>';
        $li = '<li class="icon ' . esc_attr(get_option('sharewave_button_animation')) . ' platform-' . esc_attr($key) . '">';
        $label = esc_attr($name);

        if ('clone' === $key) {
            return $li . '<button type="button" class="sharewave-copy" aria-label="' . $label . '" data-url="' .
                esc_url($page_url) . '">' . $icon . '</button></li>';
        }

        $protocols = 'viber' === $key ? ['viber'] : ['https', 'mailto'];
        $raw_url = 'envelope' === $key
            ? $target . rawurlencode(get_bloginfo('name')) . '&body=' . rawurlencode($page_url)
            : $target . rawurlencode($page_url);
        $new_tab = in_array($key, ['viber', 'envelope'], true) ? '' : ' target="_blank" rel="noopener noreferrer"';

        return $li . '<a aria-label="' . $label . '" href="' . esc_url($raw_url, $protocols) .
            '"' . $new_tab . '>' . $icon . '</a></li>';
    }

    private function build_buttons_html($page_url, $placement, $mobile_view) {
        $platforms = get_option('sharewave_platforms_enabled');
        if (!$page_url || !is_array($platforms) || !$platforms) {
            return '';
        }

        $names = $this->get_platform_names();
        $buttons = [];
        foreach ($platforms as $key) {
            if (is_string($key) && isset($this->platforms[$key]) && !isset($buttons[$key])) {
                $buttons[$key] = $this->build_li($key, $this->platforms[$key], $page_url, $names[$key]);
            }
        }
        if (!$buttons) {
            return '';
        }

        $show_more_after = absint(get_option('sharewave_show_more_button_after', 5));
        $visible = array_slice($buttons, 0, $show_more_after);
        $hidden = array_slice($buttons, $show_more_after);
        $classes = get_option('sharewave_button_design', 'radio-button') . ' ' . $placement . ' ' . $mobile_view;
        $html = '<div class="shr_wv-buttons ' . esc_attr($classes) . '"><ul class="icons">';
        $html .= implode('', $visible);

        if ($hidden) {
            $panel = wp_unique_id('sharewave-more-');
            $html .= '<li class="icon sharewave-more-control"><button type="button" class="more-button icon" aria-expanded="false" aria-controls="' .
                esc_attr($panel) . '" aria-label="' . esc_attr__('More sharing options', 'sharek-me') . '">' .
                '<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19 11h-6V5h-2v6H5v2h6v6h2v-6h6z"/></svg></button></li>';
            $html .= '<li class="sharewave-more-group" hidden><ul class="more-icons" id="' . esc_attr($panel) . '">' .
                implode('', $hidden) . '</ul></li>';
        }

        return $html . '</ul><span class="sharewave-status" role="status"></span></div>';
    }

    /**
     * Use the queried view instead of the global post, which may be a loop item.
     */
    private function get_page_url() {
        if (is_404() || is_feed()) {
            return '';
        }
        if (is_singular()) {
            return wp_get_canonical_url(get_queried_object_id());
        }

        if (is_front_page()) {
            $url = home_url('/');
        } elseif (is_home()) {
            $url = get_permalink(get_option('page_for_posts'));
        } elseif (is_search()) {
            $url = get_search_link();
        } elseif (is_category() || is_tag() || is_tax()) {
            $url = get_term_link(get_queried_object());
        } elseif (is_post_type_archive()) {
            $post_type = get_query_var('post_type');
            $url = get_post_type_archive_link(is_array($post_type) ? reset($post_type) : $post_type);
        } elseif (is_author()) {
            $url = get_author_posts_url(get_queried_object_id());
        } elseif (is_day()) {
            $url = get_day_link(get_query_var('year'), get_query_var('monthnum'), get_query_var('day'));
        } elseif (is_month()) {
            $url = get_month_link(get_query_var('year'), get_query_var('monthnum'));
        } elseif (is_year()) {
            $url = get_year_link(get_query_var('year'));
        } else {
            $url = home_url('/');
        }

        if (is_wp_error($url) || !$url) {
            return '';
        }

        $page = max(1, (int) get_query_var('paged'));
        return $page > 1 ? get_pagenum_link($page, false) : $url;
    }

    public function sharewave_show_sharing_buttons($content) {
        $post_types = get_option('sharewave_posttype');
        if (!is_singular() || !in_the_loop() || !is_main_query() ||
            !is_array($post_types) || !in_array(get_post_type(), $post_types, true)) {
            return $content;
        }

        return $content . $this->build_buttons_html($this->get_page_url(), 'after-content', get_option('sharewave_mobile_view', 'normal-view'));
    }

    public function sharewave_render_floating_buttons() {
        // Markup is generated exclusively by build_buttons_html().
        echo $this->build_buttons_html($this->get_page_url(), get_option('sharewave_button_placement'), get_option('sharewave_mobile_view', 'normal-view')); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function sharewave_shortcode() {
        return $this->build_buttons_html($this->get_page_url(), 'after-content', 'normal-view');
    }
}
