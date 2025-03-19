<?php

class Shrk_Me_Public {

    public $platforms = [
        'facebook-f'         => 'https://www.facebook.com/sharer/sharer.php?u=',
        'x-twitter'          => 'https://x.com/intent/tweet?url=',
        'pinterest'          => 'http://pinterest.com/pin/create/button/?url=',
        'linkedin-in'        => 'https://www.linkedin.com/sharing/share-offsite/?url=',   
        'whatsapp'           => 'https://api.whatsapp.com/send?text=',
        'telegram'           => 'https://t.me/share/url?url=',
        'envelope'           => 'mailto:?subject=',
        'reddit'             => 'https://www.reddit.com/submit?url=',
        'facebook-messenger' => 'https://m.me/?link=',
        'viber'              => 'viber://forward?text=',
        'flipboard'          => 'https://share.flipboard.com/bookmarklet/popout?url=',
        'clone'              => 'javascript:void(0)',
    ];      
    public $platform_count = 0;
    public $visible_platforms = [];
    public $hidden_platforms = [];

    public function shrk_me_init() {

        add_action('wp_enqueue_scripts', [$this, 'shrk_me_enqueue_scripts']);
        
        if ( get_option( 'shrk_me_shortcode') == 'on' ) {
           add_shortcode( 'sharek_me', [$this, 'shrk_me_shortcode' ] ); 
        }else{
            add_filter( 'the_content', [$this, 'shrk_me_show_sharing_buttons' ]);
        }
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

    /**
     * Show the share icons in the public-facing side of the site.
     */	
    public function shrk_me_show_sharing_buttons( $content ){
        $shrk_me_post_types = get_option( 'shrk_me_posttype' );
        $shrk_me_platforms_enabled = get_option( 'shrk_me_platforms_enabled' );
        $shrk_me_post_url = esc_url( get_permalink( get_the_ID() ) );
        $shrk_me_current_type = get_post_type();
        $ordered_platforms = []; 
          
        if ( is_array( $shrk_me_post_types ) && in_array( $shrk_me_current_type, $shrk_me_post_types ) && !empty($shrk_me_platforms_enabled) ) {
                

                $content .= '<div class="shrk_me-buttons '. get_option('shrk_me_button_design', 'radio-button') .' '. get_option('shrk_me_button_placement', 'after-content') .' '. get_option('shrk_me_mobile_view', 'normal-view') .'">';
                $content .= '<ul class="icons">';

                $filtered_platforms = array_intersect_key($this->platforms, array_flip($shrk_me_platforms_enabled));
                foreach ($shrk_me_platforms_enabled as $key) {
                    if (isset($filtered_platforms[$key])) {
                        $ordered_platforms[$key] = $filtered_platforms[$key];
                    }
                }

                foreach ($ordered_platforms as $platform_key => $platform_value) {
                    $this->platform_count++;
                    if ($this->platform_count <= get_option('shrk_me_show_more_button_after', 5)) {

                        $this->visible_platforms[] = '<li class="icon '. esc_attr(get_option('shrk_me_button_animation')) .'"><a target="_blank" id="shrk_me_button_'. esc_attr( $platform_key ) .'" href="'. esc_url($platform_value) . (($platform_key != "clone") ? $shrk_me_post_url : '" data-url="' . esc_url($shrk_me_post_url)) . '"><i class="fa-'. (($platform_key == "clone") ? "regular" : "brands") .' fa-'. esc_attr( $platform_key ) .'"></i></a></li>';
                    } else {
                        $this->hidden_platforms[] = '<li class="icon '. esc_attr(get_option('shrk_me_button_animation')) .'"><a target="_blank" id="shrk_me_button_'. esc_attr( $platform_key ) .'" href="'. esc_url($platform_value) . (($platform_key != "clone") ? $shrk_me_post_url : '" data-url="' . esc_url($shrk_me_post_url)) . '"><i class="fa-'. (($platform_key == "clone") ? "regular" : "brands") .' fa-'. esc_attr( $platform_key ) .'"></i></a></li>';
                    }
                }

                $content .= implode('', $this->visible_platforms);

                if (!empty($this->hidden_platforms)) {
                    $content .= '<li class="more-button icon"><i class="fa-solid fa-plus"></i></li>';
                }
                
                $content .= '<ul class="more-icons">';
                $content .= implode('', $this->hidden_platforms);
                $content .= '</ul>'; 
                $content.='</ul>';
                $content.='</div>';
                
                return $content;
                
		
        }else{
        return $content;
        }

    } 

    public function shrk_me_shortcode() {
       $shrk_me_platforms_enabled = get_option('shrk_me_platforms_enabled', []);
        $shrk_me_post_url = esc_url(get_permalink(get_the_ID()));

        $ordered_platforms = [];
        $filtered_platforms = array_intersect_key($this->platforms, array_flip($shrk_me_platforms_enabled));

        foreach ($shrk_me_platforms_enabled as $key) {
            if (isset($filtered_platforms[$key])) {
                $ordered_platforms[$key] = $filtered_platforms[$key];
            }
        }
        ?>
        <div class="shrk_me-buttons <?php echo esc_attr(get_option('shrk_me_button_design', 'rounded-design')) ?>">
            <ul class="icons">
                
                <?php 
                $this->platform_count = 0;
                $visible_platforms = [];
                $hidden_platforms = [];
                $show_more_after = (int) get_option('shrk_me_show_more_button_after', 5);

                foreach ($ordered_platforms as $platform_key => $platform_value) {
                    $this->platform_count++;
                    $icon_html = '<li class="icon ' . esc_attr(get_option('shrk_me_button_animation')) . '">
                                    <a target="_blank" id="shrk_me_button_'. esc_attr( $platform_key ) .'" href="'. esc_url($platform_value) . (($platform_key != "clone") ? $shrk_me_post_url : '" data-url="' . esc_url($shrk_me_post_url)) . '">
                                        <i class="fa-'. (($platform_key == "clone") ? "regular" : "brands") .' fa-' . esc_attr($platform_key) . '"></i>
                                    </a>
                                </li>';

                    if ($this->platform_count <= $show_more_after) {
                        $visible_platforms[] = $icon_html;
                    } else {
                        $hidden_platforms[] = $icon_html;
                    }
                }

                echo implode('', $visible_platforms);

                if (!empty($hidden_platforms)) { ?>
                    <li class="more-button icon"><i class="fa-solid fa-plus"></i></li>
                    <ul class="more-icons">
                        <?php echo implode('', $hidden_platforms) ?>
                    </ul>
                <?php } ?>

            </ul>
        </div>
        
       <?php 
    }


}