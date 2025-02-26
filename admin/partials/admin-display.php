<?php
// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
	die;
}

$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

if ( isset( $_GET['_wpnonce'] ) ) {

    $sanitized_nonce = sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) );

    if ( ! wp_verify_nonce( $sanitized_nonce, 'sharek_me_tab_change' ) ) {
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
        <i class="fas fa-share-alt"></i>
        <?php esc_html_e( 'Sharek Me Settings', 'sharek-me' ); ?>
    </h1>
    <h2 class="nav-tab-wrapper">
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharek-me&tab=general', 'sharek_me_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'general' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-cogs"></i> <?php echo esc_html__( 'General Settings', 'sharek-me' ); ?>
        </a>
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharek-me&tab=style', 'sharek_me_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'style' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-paint-brush"></i> <?php echo esc_html__( 'Style Settings', 'sharek-me' ); ?>
        </a>
        <a href="<?php echo esc_url( wp_nonce_url( '?page=sharek-me&tab=advanced', 'sharek_me_tab_change' ) ); ?>" 
           class="nav-tab <?php echo $active_tab == 'advanced' ? 'nav-tab-active' : ''; ?>">
           <i class="fas fa-tools"></i> <?php echo esc_html__( 'Advanced Settings', 'sharek-me' ); ?>
        </a>
    </h2>
    <form method="post" action="options.php">
        <?php
        // إضافة رقم عشوائي للنموذج للتحقق منه عند الإرسال.
        wp_nonce_field( 'shrk_me_save_settings', 'hogar_share_nonce' );

        if ( $active_tab == 'general' ) {
            settings_fields( 'shrk-me-general-settings-page' );
            do_settings_sections( 'shrk-me-general-settings-page' );
        } elseif ( $active_tab == 'style' ) {
            settings_fields( 'shrk-me-style-settings-page' );
            do_settings_sections( 'shrk-me-style-settings-page' );
        } elseif ( $active_tab == 'advanced' ) {
            settings_fields( 'shrk-me-advanced-settings-page' );
            do_settings_sections( 'shrk-me-advanced-settings-page' );
        }

        echo '<button type="submit" class="shrk-me-save-button">' . esc_html__( 'Save Settings', 'sharek-me' ) . '</button>';
        ?>
    </form>
</div>
