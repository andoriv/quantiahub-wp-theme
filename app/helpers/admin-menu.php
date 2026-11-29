<?php
/**
 * Menú de administración unificado.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Crea el menú principal "Quantia Hub" con prioridad 5
 * (antes de los CPTs y submenús) para que sea el padre de todo.
 */
add_action( 'admin_menu', 'quantia_register_admin_menu', 5 );
function quantia_register_admin_menu(): void {
    add_menu_page(
        __( 'Quantia Hub', 'quantia-hub' ),
        __( 'Quantia Hub', 'quantia-hub' ),
        'manage_options',
        'quantia-hub',
        'quantia_admin_dashboard_page',
        'dashicons-admin-generic',
        3
    );
}

/**
 * Dashboard de bienvenida con accesos rápidos.
 */
function quantia_admin_dashboard_page(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( __( 'No tienes permisos para acceder a esta página.', 'quantia-hub' ) );
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e( 'Quantia Hub', 'quantia-hub' ); ?></h1>
        <p style="color:#50575e;max-width:820px">
            <?php esc_html_e( 'Bienvenido al panel de administración del tema Quantia Hub. Usa el menú lateral para gestionar el contenido, las imágenes y la configuración del sitio.', 'quantia-hub' ); ?>
        </p>

        <h2 style="margin-top:32px"><?php esc_html_e( 'Accesos rápidos', 'quantia-hub' ); ?></h2>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;max-width:820px">
            <?php
            $quick_links = array(
                array( 'label' => __( 'Productos', 'quantia-hub' ),          'url' => admin_url( 'edit.php?post_type=producto' ),                'dashicon' => 'dashicons-chart-line' ),
                array( 'label' => __( 'Documentos legales', 'quantia-hub' ),  'url' => admin_url( 'edit.php?post_type=documento_legal' ),         'dashicon' => 'dashicons-shield' ),
                array( 'label' => __( 'Preguntas frecuentes', 'quantia-hub' ),'url' => admin_url( 'admin.php?page=quantia-faqs' ),                'dashicon' => 'dashicons-editor-help' ),
                array( 'label' => __( 'Imágenes', 'quantia-hub' ),            'url' => admin_url( 'admin.php?page=quantia-imagenes' ),            'dashicon' => 'dashicons-format-image' ),
                array( 'label' => __( 'Configuración', 'quantia-hub' ),       'url' => admin_url( 'admin.php?page=quantia-settings' ),            'dashicon' => 'dashicons-admin-settings' ),
                array( 'label' => __( 'Contactos', 'quantia-hub' ),           'url' => admin_url( 'edit.php?post_type=contacto' ),                'dashicon' => 'dashicons-email' ),
            );
            foreach ( $quick_links as $link ) : ?>
                <a href="<?php echo esc_url( $link['url'] ); ?>"
                   class="card"
                   style="display:flex;align-items:center;gap:12px;padding:16px;text-decoration:none;color:#0B1F17;max-width:none;margin:0">
                    <span class="dashicons <?php echo esc_attr( $link['dashicon'] ); ?>" style="color:#00AC69;font-size:24px;width:24px;height:24px"></span>
                    <strong><?php echo esc_html( $link['label'] ); ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
}