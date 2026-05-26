<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}
?>
<div class="wrap">
    <h1><?php esc_html_e( 'Instructions', 'sharek-me' ); ?></h1>
    
    <div id="shrk-wv-instructions">
        <h2><?php esc_html_e( 'How to Use Shortcodes', 'sharek-me' ); ?></h2>
        <p><?php esc_html_e( 'You can easily display the sharing buttons anywhere on your website using the following shortcode:', 'sharek-me' ); ?></p>
        
        <div class="shrk-wv-code-snippet">
            <pre><code id="sharewave-shortcode">[sharewave]</code></pre>
            <button class="shrk-wv-copy-btn"><svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M16 1H4C2.9 1 2 1.9 2 3v14h2V3h12V1zm3 4H8C6.9 5 6 5.9 6 7v14c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V7c0-1.1-.9-2-2-2zm0 16H8V7h11v14z"/></svg></button>
        </div>

        <p><?php esc_html_e( 'Simply paste this shortcode in any post, page, or widget to display the sharing buttons.', 'sharek-me' ); ?></p>
        
        <hr>

        <h2><?php esc_html_e( 'Settings Overview', 'sharek-me' ); ?></h2>
        <p><?php esc_html_e( 'The plugin provides three main settings sections:', 'sharek-me' ); ?></p>

        <div class="shrk-wv-settings-sections">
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
                /* translators: %1$s is the contact page link, %2$s is the support forum link */
                __( 'For support or to report an issue, you can reach me through the <a href="%1$s" style="color: #F77F00; font-weight: 700;" target="_blank">contact page</a> or create a topic in the <a href="%2$s" style="color: #F77F00; font-weight: 700;" target="_blank">support forum</a>.', 'sharek-me' ),
                esc_url( 'https://mokhtarbensaid.com/contact/' ),
                esc_url( 'https://wordpress.org/support/plugin/sharek-me/' )
            )
        );
        ?>
        </p>

        <hr>

        <h2><?php esc_html_e( 'More Plugins by the Same Developer', 'sharek-me' ); ?></h2>
        <p><?php esc_html_e( 'Check out my other WordPress plugins:', 'sharek-me' ); ?></p>

        <div class="shrk-wv-other-plugins">
            <div class="shrk-wv-plugin-card">
                <h3><a href="https://wordpress.org/plugins/phone-validator-with-flags-for-woocommerce/" target="_blank"><?php esc_html_e( 'Phone Validator with Flags for WooCommerce', 'sharek-me' ); ?></a></h3>
                <p><?php esc_html_e( 'Validates phone numbers with country flags on WooCommerce checkout.', 'sharek-me' ); ?></p>
            </div>
            <div class="shrk-wv-plugin-card">
                <h3><a href="https://wordpress.org/plugins/khattat-arabic-fonts/" target="_blank"><?php esc_html_e( 'Khattat - Arabic Fonts', 'sharek-me' ); ?></a></h3>
                <p><?php esc_html_e( 'A curated collection of beautiful Arabic fonts for your WordPress site.', 'sharek-me' ); ?></p>
            </div>
            <div class="shrk-wv-plugin-card">
                <h3><a href="https://wordpress.org/plugins/daleel-arabic-states-for-woocommerce/" target="_blank"><?php esc_html_e( 'Daleel - Arabic States for WooCommerce', 'sharek-me' ); ?></a></h3>
                <p><?php esc_html_e( 'Adds Arabic state/province options to WooCommerce checkout for Arab countries.', 'sharek-me' ); ?></p>
            </div>
            <div class="shrk-wv-plugin-card">
                <h3><a href="https://wordpress.org/plugins/saudi-currency/" target="_blank"><?php esc_html_e( 'Saudi Currency', 'sharek-me' ); ?></a></h3>
                <p><?php esc_html_e( 'Adds Saudi Riyal currency support to WooCommerce.', 'sharek-me' ); ?></p>
            </div>
        </div>

        <hr>

        <h2><?php esc_html_e( 'Rate my Plugin', 'sharek-me' ); ?></h2>
        <p>🥰
            <?php
            echo wp_kses_post(
                sprintf(
                    /* translators: %s is the a link */
                    __( 'If you love the plugin <strong>ShareWave</strong>, please leave a <a href="%s" style="color: #F77F00; font-weight: 700;" target="_blank">positive review</a> to help me improve. Thank you!', 'sharek-me' ),
                    esc_url( 'https://wordpress.org/support/plugin/sharek-me/reviews/#new-post' )
                )
            );
            ?>
            ❤️
        </p>
    </div>
</div>