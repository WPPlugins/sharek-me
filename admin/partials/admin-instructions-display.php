<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

?>
<div class="wrap">
        <h1><?php esc_html_e( 'Instructions', 'sharek-me' ); ?></h1>
        
        <div id="shrk-me-instructions">
            <h2><?php esc_html_e( 'How to Use Shortcodes', 'sharek-me' ); ?></h2>
            <p><?php esc_html_e( 'You can easily display the sharing buttons anywhere on your website using the following shortcode:', 'sharek-me' ); ?></p>
            
            <div class="shrk-me-code-snippet">
                <pre><code id="sharek-me-shortcode">[sharek_me]</code></pre>
                <button class="shrk-me-copy-btn"><i class="fa-regular fa-clone"></i></button>
            </div>

            <p><?php esc_html_e( 'Simply paste this shortcode in any post, page, or widget to display the sharing buttons.', 'sharek-me' ); ?></p>
            
            <hr>

            <h2><?php esc_html_e( 'Settings Overview', 'sharek-me' ); ?></h2>
            <p><?php esc_html_e( 'The plugin provides three main settings sections:', 'sharek-me' ); ?></p>

            <div class="shrk-me-settings-sections">
                <h3><?php esc_html_e( '1. General Settings', 'sharek-me' ); ?></h3>
                <p><?php esc_html_e( 'This section allows you to manage the visibility of sharing buttons. You can enable or disable specific platforms and choose the post types where the buttons should appear.', 'sharek-me' ); ?></p>
                <p><?php esc_html_e( 'You can also use the shortcode, Note that you can use shortcode only or post type only not the both.', 'sharek-me' ); ?></p>

                <h3><?php esc_html_e( '2. Style Settings', 'sharek-me' ); ?></h3>
                <p><?php esc_html_e( 'Customize the appearance of the sharing buttons. You can change the button shapes, colors, and placement (floating or inline).', 'sharek-me' ); ?></p>

                <h3><?php esc_html_e( '3. Advanced Settings', 'sharek-me' ); ?></h3>
                <p><?php esc_html_e( 'Rearrange the order of the social media icons using a drag-and-drop interface. Additionally, you can add custom CSS to fine-tune the styles.', 'sharek-me' ); ?></p>
            </div>

            <hr>

            <h2><?php esc_html_e( 'Need Help?', 'sharek-me' ); ?></h2>
            <p>
            <?php 
            echo wp_kses_post( 
                sprintf(
                    /* translators: %s is the a link */
                    __( 'If you have any questions or need assistance, feel free to leave it in <a href="%s" target="_blank">support page</a>.', 'sharek-me' ), 
                    esc_url( 'https://wordpress.org/support/plugin/sharek-me/' ) 
                ) 
            );
            ?>

            </p>

            <hr>

            <h2><?php esc_html_e( 'Rate my Plugin', 'sharek-me' ); ?></h2>

            <p>🥰 
                <?php 
                echo wp_kses_post( 
                    sprintf(
                        /* translators: %s is the a link */
                        __( 'If you love the plugin <strong>Sharek Me</strong>, please leave a <a href="%s" target="_blank">positive review</a> to help me improve. Thank you!', 'sharek-me' ), 
                        esc_url( 'https://wordpress.org/support/plugin/sharek-me/reviews/#new-post' ) 
                    ) 
                );
                ?>  
                ❤️
            </p>            
        </div>
    </div>