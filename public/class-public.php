<?php

class Shrk_Me_Public {
    public function shrk_me_init() {
        // Enqueue the frontend CSS and JS files.
        add_action('wp_enqueue_scripts', [$this, 'shrk_me_enqueue_scripts']);
        add_filter( 'the_content', [$this, 'shrk_me_show_sharing_buttons' ]);
    }

    public function shrk_me_enqueue_scripts() {
        
        wp_enqueue_style(
            'shrk-me-fontawesome',
            SHRKME_URL . 'public/assets/css/fontawesome/all.min.css',
            [],
            SHRKME_VERSION
        );

        wp_enqueue_style(
            'shrk-me-style',
            SHRKME_URL . 'public/assets/css/style.css',
            [],
            SHRKME_VERSION
        );

        wp_enqueue_script(
            'shrk-me-script',
            SHRKME_URL . 'public/assets/js/script.js',
            ['jquery'],
            SHRKME_VERSION,
            true
        );

        $space_between = esc_html(get_option('shrk_me_space_between_buttons')) ?? '';
        $custom_color = esc_html(get_option('shrk_me_button_color'));
        $custom_color = ($custom_color === 'color-custom') ? get_option('shrk_me_button_custom_color') : '';
        $custom_color = sanitize_hex_color($custom_color);

        $custom_css = esc_html(get_option('shrk_me_custom_css'));
        if (!empty($custom_color) || !empty($custom_css) || !empty($space_between)) {
            $custom_styles = "
                .shrk_me-buttons .icons .icon .fa-brands{
                    background-color: {$custom_color} !important;
                }
                .shrk_me-buttons .icons,
                .shrk_me-buttons .more-icons{
                    row-gap: {$space_between}px !important;
                    column-gap: {$space_between}px !important;
                }
                {$custom_css}

            ";
            wp_add_inline_style('shrk-me-style', esc_html( $custom_styles ));        
        }    
    }

    /**
     * Show the share icons in the public-facing side of the site.
     *
     * @since    1.0.0
     */	
    public function shrk_me_show_sharing_buttons( $content ){

        $shrk_me_post_types = get_option( 'shrk_me_posttype' );
        $shrk_me_platforms_enabled = get_option( 'shrk_me_platforms_enabled' );
        $shrk_me_post_url = esc_url( get_permalink( get_the_ID() ) );
        $shrk_me_current_type = get_post_type();
        
        $platforms = [
            'facebook-f'    => 'https://www.facebook.com/sharer/sharer.php?u=',
            'x-twitter'     => 'https://x.com/intent/tweet?url=',
            'pinterest'     => 'http://pinterest.com/pin/create/button/?url=',
            'linkedin-in'   => 'https://www.linkedin.com/sharing/share-offsite/?url=',   
            'whatsapp'      => 'https://api.whatsapp.com/send?text=',
            'telegram'      => 'https://t.me/share/url?url=',
            'envelope'      => 'mailto:?subject=',
            'reddit'        => 'https://www.reddit.com/submit?url=',
            'facebook-messenger' => 'https://m.me/?link=',
            'viber'         => 'viber://forward?text=',
            'flipboard'     => 'https://share.flipboard.com/bookmarklet/popout?url=',
        ];        

        if ( is_array( $shrk_me_post_types ) && in_array( $shrk_me_current_type, $shrk_me_post_types ) && isset($shrk_me_platforms_enabled) && !empty($shrk_me_platforms_enabled) ) {


                $content .= '<div class="shrk_me-buttons '. get_option('shrk_me_button_design') .' '. get_option('shrk_me_button_placement') .'">';
                $content .= '<ul class="icons">';

                $platform_count = 0;
                $visible_platforms = [];
                $hidden_platforms = [];
                
                foreach ($platforms as $platform_key => $platform_value) {

                    if ( in_array($platform_key , $shrk_me_platforms_enabled) ) {

                        $platform_count++;
                        if ($platform_count <= get_option('shrk_me_show_more_button_after', 5)) {

                            $visible_platforms[] = '<li class="icon '. get_option('shrk_me_button_animation') .'"><a target="_blank" href="'. $platform_value . $shrk_me_post_url . '"><i class="fa-brands fa-'. $platform_key .'"></i></a></li>';
                        } else {
                            $hidden_platforms[] = '<li class="icon"><a target="_blank" href="'. $platform_value . $shrk_me_post_url . '"><i class="fa-brands fa-'. $platform_key .'"></i></a></li>';
                        }
                    }
                }

                $content .= implode('', $visible_platforms);

                if (!empty($hidden_platforms)) {
                    $content .= '<li class="more-button icon"><i class="fa-solid fa-plus"></i></li>';
                }

                $content .= '<ul class="more-icons">';
                $content .= implode('', $hidden_platforms);
                $content .= '</ul>';
                $content.='</ul>';
                $content.='</div>';
                
                return $content;
                
		
        }else{
        return $content;
        }

    }    


}
