<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

if ( isset( $_GET['_wpnonce'] ) ) {

    $sanitized_nonce = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );

    if ( ! wp_verify_nonce( $sanitized_nonce, 'sharewave_tab_change' ) ) {
        wp_die( esc_html__( 'Invalid nonce verification!', 'sharek-me' ) );
    }
}
$sanitized_settings_updated = isset( $_GET['settings-updated'] ) ?  sanitize_text_field( wp_unslash( $_GET['settings-updated'] ) ) : '';
if ( isset( $sanitized_settings_updated ) && $sanitized_settings_updated ) {
    echo '<div class="notice notice-success is-dismissible">
            <p>' . esc_html__( 'Settings saved successfully.', 'sharek-me' ) . '</p>
            </div>';
}
?>
<div class="wrap">
    <h1>
        <?php esc_html_e( 'Settings', 'sharek-me' ); ?>
    </h1>
    <h2 class="nav-tab-wrapper">
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharewave&tab=general', 'sharewave_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-cogs"></i> <?php echo esc_html__( 'General Settings', 'sharek-me' ); ?>
        </a>
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharewave&tab=style', 'sharewave_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'style' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-paint-brush"></i> <?php echo esc_html__( 'Style Settings', 'sharek-me' ); ?>
        </a>
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharewave&tab=advanced', 'sharewave_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'advanced' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-tools"></i> <?php echo esc_html__( 'Advanced Settings', 'sharek-me' ); ?>
        </a>
    </h2>
    <form method="post" action="options.php">
        <?php
        // Add nonce for security
        wp_nonce_field( 'sharewave_save_settings', 'hogar_share_nonce' );

        if ( $active_tab == 'general' ) {
            settings_fields( 'shrk-wv-general-settings-page' );
            do_settings_sections( 'shrk-wv-general-settings-page' );
        } elseif ( $active_tab == 'style' ) {
            settings_fields( 'shrk-wv-style-settings-page' );
            do_settings_sections( 'shrk-wv-style-settings-page' );
        } elseif ( $active_tab == 'advanced' ) {
            settings_fields( 'shrk-wv-advanced-settings-page' );
            do_settings_sections( 'shrk-wv-advanced-settings-page' );
        }

        echo '<button type="submit" class="shrk-wv-save-button">' . esc_html__( 'Save Settings', 'sharek-me' ) . '</button>';
        ?>
    </form>
</div>
