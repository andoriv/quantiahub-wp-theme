<?php
/**
 * Registro central de imágenes del sitio.
 *
 * Cada imagen tiene: label, description (opcional), default (URL),
 * legacy_key (opcional: lee de quantia_option() si no hay override),
 * size (opcional: tamaño WP para attachment), alt (opcional).
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

function quantia_media_registry(): array {
    $base_url = get_template_directory_uri() . '/assets';
    
    return array(
        'marca' => array(
            'label'       => __( 'Marca e identidad', 'quantia-hub' ),
            'description' => __( 'Logo, imagen social y logos de entidades reguladoras.', 'quantia-hub' ),
            'items'       => array(
                'brand_logo' => array(
                    'label'       => __( 'Logo principal', 'quantia-hub' ),
                    'description' => __( 'Logo que aparece en el header y el footer.', 'quantia-hub' ),
                    'default'     => $base_url . '/logo-de-quantia.png',
                    'alt'         => 'Quantia Hub',
                ),
                'og_default' => array(
                    'label'       => __( 'Imagen para compartir (Open Graph)', 'quantia-hub' ),
                    'description' => __( 'Imagen que se muestra al compartir el sitio en redes y WhatsApp.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/hero/hero-quantia-hub.webp',
                    'alt'         => 'Quantia Hub',
                ),
                'regulator_sbp' => array(
                    'label'   => __( 'Logo Superintendencia de Bancos', 'quantia-hub' ),
                    'default' => $base_url . '/images/brand/Logo_Superintendencia-de-Bancos-de-Panama.png',
                    'alt'     => 'SBP',
                ),
                'regulator_smv' => array(
                    'label'   => __( 'Logo Superintendencia del Mercado de Valores', 'quantia-hub' ),
                    'default' => $base_url . '/images/brand/logo_Superintendencia-del-Mercado-de-Valores.png',
                    'alt'     => 'SMV',
                ),
                'regulator_latinex' => array(
                    'label'   => __( 'Logo Latinex', 'quantia-hub' ),
                    'default' => $base_url . '/images/brand/Logo_Latinex.png',
                    'alt'     => 'Latinex',
                ),
            ),
        ),

        'inicio' => array(
            'label'       => __( 'Inicio', 'quantia-hub' ),
            'description' => __( 'Imágenes que aparecen en la portada y en secciones destacadas.', 'quantia-hub' ),
            'items'       => array(
                'home_hero_background' => array(
                    'label'       => __( 'Fondo del hero', 'quantia-hub' ),
                    'description' => __( 'Imagen grande de fondo al inicio de la portada.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/hero/hero-quantia-hub.webp',
                    'legacy_key'  => 'home_hero_background',
                    'size'        => 'quantia-hero',
                ),
                'home_team_image' => array(
                    'label'       => __( 'Equipo (Nosotros)', 'quantia-hub' ),
                    'description' => __( 'Imagen del equipo en la página Nosotros.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/products/MMG.webp',
                    'legacy_key'  => 'home_team_image',
                ),
                'home_learn_image' => array(
                    'label'       => __( 'Aprende', 'quantia-hub' ),
                    'description' => __( 'Imagen lateral del hero en la página Aprende.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/products/Quantia-Aprender.jpg',
                    'legacy_key'  => 'home_learn_image',
                ),
                'home_trust_bank' => array(
                    'label'       => __( 'Confianza (MMG)', 'quantia-hub' ),
                    'description' => __( 'Imagen de la sección "Detrás de la app hay un banco real".', 'quantia-hub' ),
                    'default'     => $base_url . '/images/products/MMG.webp',
                ),
            ),
        ),

        'productos' => array(
            'label'       => __( 'Productos (imágenes de la web)', 'quantia-hub' ),
            'description' => __( 'Imágenes que aparecen en las páginas de cada producto: hero y detalle. Distintas de las pantallas de la app (ver sección Frames).', 'quantia-hub' ),
            'items'       => array(
                'producto_inversiones_hero'   => array( 'label' => __( 'Inversiones · Imagen hero (web)', 'quantia-hub' ),        'default' => $base_url . '/images/products/Quantia-Hub-Inversiones.jpg' ),
                'producto_inversiones_detail' => array( 'label' => __( 'Inversiones · Imagen de detalle (web)', 'quantia-hub' ), 'default' => $base_url . '/images/products/Quantia-Hub-Invierte.jpg' ),
                'producto_alcancias_hero'     => array( 'label' => __( 'Alcancías · Imagen hero (web)', 'quantia-hub' ),          'default' => $base_url . '/images/products/Quantia-Alcancias.jpg' ),
                'producto_alcancias_detail'   => array( 'label' => __( 'Alcancías · Imagen de detalle (web)', 'quantia-hub' ),   'default' => $base_url . '/images/products/Quantia-Alcancia.jpg' ),
                'producto_jubilacion_hero'    => array( 'label' => __( 'Jubilación · Imagen hero (web)', 'quantia-hub' ),         'default' => $base_url . '/images/products/Quantia-Jubilaciones.jpg' ),
                'producto_jubilacion_detail'  => array( 'label' => __( 'Jubilación · Imagen de detalle (web)', 'quantia-hub' ),  'default' => $base_url . '/images/products/Quantia_Jubulacion.jpg' ),
                'producto_tarjeta_hero'       => array( 'label' => __( 'Tarjeta Visa Débito · Imagen hero (web)', 'quantia-hub' ), 'default' => $base_url . '/images/products/Quantia-Tarjetas.jpg' ),
                'producto_tarjeta_detail'     => array( 'label' => __( 'Tarjeta Visa Débito · Imagen de detalle (web)', 'quantia-hub' ), 'default' => $base_url . '/images/products/Quantia-Tarjeta.jpg' ),
            ),
        ),

        'contacto' => array(
            'label'       => __( 'Contacto y soporte', 'quantia-hub' ),
            'description' => __( 'Imágenes del Centro de ayuda y Soporte.', 'quantia-hub' ),
            'items'       => array(
                'contact_support_image' => array(
                    'label'       => __( 'Centro de ayuda', 'quantia-hub' ),
                    'description' => __( 'Foto del agente atendiendo. Aparece en /soporte/.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/products/Quantia-Soporte.jpg',
                    'legacy_key'  => 'support_image',
                ),
            ),
        ),

        'frames' => array(
            'label'       => __( 'Frames (pantallas de la app)', 'quantia-hub' ),
            'description' => __( 'Capturas reales de la app Quantia Hub. Reemplazan el contenido interior del marco del teléfono. Si dejas una vacía, se mantiene el mockup original del tema.', 'quantia-hub' ),
            'items'       => array(
                'frame_inversiones' => array(
                    'label'       => __( 'Inversiones · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Portafolio de inversiones con rendimiento y distribución por fondo.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Inversion.png',
                ),
                'frame_jubilacion' => array(
                    'label'       => __( 'Jubilación · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Fondo de jubilación con saldo acumulado y aportes.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Jubilacion.png',
                ),
                'frame_inicio' => array(
                    'label'       => __( 'Cuenta corriente · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Pantalla de inicio de la app con el saldo y accesos rápidos.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Inicio.png',
                ),
                'frame_kuara' => array(
                    'label'       => __( 'Kuara · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Transferencia interbancaria Kuara con banco destino y confirmación.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Kuara.png',
                ),
                'frame_alcancias' => array(
                    'label'       => __( 'Alcancías · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Alcancías META y LIBRE con metas y porcentaje de avance.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Alcancias.png',
                ),
                'frame_tarjeta' => array(
                    'label'       => __( 'Tarjeta Visa Débito · Pantalla de la app', 'quantia-hub' ),
                    'description' => __( 'Visa Débito con movimientos y bloqueo de tarjeta.', 'quantia-hub' ),
                    'default'     => $base_url . '/images/frames/Quantia-Tarjeta.png',
                ),
            ),
        ),
    );
}

/**
 * Devuelve la definición de una imagen por key, o null.
 */
function quantia_media_registry_item( string $key ): ?array {
    foreach ( quantia_media_registry() as $group ) {
        if ( isset( $group['items'][ $key ] ) ) {
            return $group['items'][ $key ];
        }
    }
    return null;
}