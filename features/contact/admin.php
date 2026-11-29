<?php
/**
 * Administración de contactos.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

/**
 * Personaliza las columnas de la lista de contactos.
 */
add_filter(
    'manage_contacto_posts_columns',
    'quantia_contact_columns'
);

function quantia_contact_columns( $columns ): array {
    $new = array();

    if ( isset( $columns['cb'] ) ) {
        $new['cb'] = $columns['cb'];
    }

    $new['title']       = __( 'Nombre', 'quantia-hub' );
    $new['email']       = __( 'Email', 'quantia-hub' );
    $new['phone']       = __( 'Teléfono', 'quantia-hub' );
    $new['mail_status'] = __( 'Estado correo', 'quantia-hub' );
    $new['date']        = __( 'Fecha', 'quantia-hub' );

    return $new;
}


/**
 * Muestra el contenido de las columnas personalizadas.
 */
add_action(
    'manage_contacto_posts_custom_column',
    'quantia_contact_column_content',
    10,
    2
);

function quantia_contact_column_content(
    $column,
    $post_id
): void {

    switch ( $column ) {

        case 'email':

            $email = get_post_meta(
                $post_id,
                '_quantia_contact_email',
                true
            );

            if ( $email ) {
                echo '<a href="mailto:'
                    . esc_attr( $email )
                    . '">'
                    . esc_html( $email )
                    . '</a>';
            } else {
                echo '—';
            }

            break;


        case 'phone':

            $phone = get_post_meta(
                $post_id,
                '_quantia_contact_phone',
                true
            );

            echo $phone
                ? esc_html( $phone )
                : '—';

            break;


        case 'mail_status':

            $status = get_post_meta(
                $post_id,
                '_quantia_contact_mail_status',
                true
            );

            switch ( $status ) {

                case 'sent':
                    echo '<span style="color:#008a20;font-weight:600;">✓ Enviado</span>';
                    break;

                case 'failed':
                    echo '<span style="color:#d63638;font-weight:600;">✕ Fallido</span>';
                    break;

                case 'invalid_recipient':
                    echo '<span style="color:#d63638;font-weight:600;">✕ Destinatario inválido</span>';
                    break;

                case 'pending':
                    echo '<span style="color:#996800;font-weight:600;">● Pendiente</span>';
                    break;

                default:
                    echo '<span style="color:#646970;">— Sin información</span>';
                    break;
            }

            break;
    }
}


/**
 * Agrega la caja con el detalle del contacto.
 */
add_action(
    'add_meta_boxes',
    'quantia_contact_metabox'
);

function quantia_contact_metabox(): void {

    add_meta_box(
        'quantia_contact_details',
        __( 'Detalle del contacto', 'quantia-hub' ),
        'quantia_render_contact_metabox',
        'contacto',
        'normal',
        'high'
    );
}


/**
 * Renderiza el detalle completo del contacto.
 */
function quantia_render_contact_metabox( $post ): void {

    $first = get_post_meta( $post->ID, '_quantia_contact_first_name', true );
    $last  = get_post_meta( $post->ID, '_quantia_contact_last_name', true );

    if ( $first === '' && $last === '' ) {
        $legacy_name = get_post_meta( $post->ID, '_quantia_contact_name', true );
        if ( $legacy_name ) {
            $first = $legacy_name;
        }
    }

    $email     = get_post_meta( $post->ID, '_quantia_contact_email', true );
    $phone     = get_post_meta( $post->ID, '_quantia_contact_phone', true );
    $ip        = get_post_meta( $post->ID, '_quantia_contact_ip', true );
    $submitted = get_post_meta( $post->ID, '_quantia_contact_submitted', true );
    $mail_status = get_post_meta( $post->ID, '_quantia_contact_mail_status', true );

    switch ( $mail_status ) {
        case 'sent':
            $mail_status_label = '✓ Enviado correctamente';
            $mail_status_color = '#008a20';
            break;
        case 'failed':
            $mail_status_label = '✕ Falló el envío';
            $mail_status_color = '#d63638';
            break;
        case 'invalid_recipient':
            $mail_status_label = '✕ Destinatario inválido';
            $mail_status_color = '#d63638';
            break;
        case 'pending':
            $mail_status_label = '● Pendiente';
            $mail_status_color = '#996800';
            break;
        default:
            $mail_status_label = '— Sin información';
            $mail_status_color = '#646970';
            break;
    }

    echo '<table class="form-table" role="presentation"><tbody>';

    echo '<tr><th scope="row" style="width:180px;"><strong>Nombre</strong></th><td>' . ( $first ? esc_html( $first ) : '—' ) . '</td></tr>';
    echo '<tr><th scope="row"><strong>Apellido</strong></th><td>' . ( $last ? esc_html( $last ) : '—' ) . '</td></tr>';

    echo '<tr><th scope="row"><strong>Email</strong></th><td>';
    if ( $email ) {
        echo '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>';
    } else {
        echo '—';
    }
    echo '</td></tr>';

    echo '<tr><th scope="row"><strong>Teléfono</strong></th><td>' . ( $phone ? esc_html( $phone ) : '—' ) . '</td></tr>';
    echo '<tr><th scope="row"><strong>IP</strong></th><td>' . ( $ip ? esc_html( $ip ) : '—' ) . '</td></tr>';
    echo '<tr><th scope="row"><strong>Fecha de envío</strong></th><td>' . ( $submitted ? esc_html( $submitted ) : '—' ) . '</td></tr>';
    echo '<tr><th scope="row"><strong>Estado del correo</strong></th><td><strong style="color:' . esc_attr( $mail_status_color ) . ';">' . esc_html( $mail_status_label ) . '</strong></td></tr>';

    echo '</tbody></table>';

    echo '<h3 style="margin-top:20px;">Mensaje</h3>';
    echo '<div style="background:#f6f7f7;padding:16px;border-radius:6px;white-space:pre-wrap;">' . esc_html( $post->post_content ) . '</div>';

    if ( $email ) {
        echo '<p style="margin-top:20px;"><a class="button button-primary" href="mailto:' . esc_attr( $email ) . '">Responder por email</a></p>';
    }
}


/**
 * Oculta los campos estándar del editor, porque el contacto es de solo consulta.
 */
add_action(
    'admin_head',
    function () {
        global $post_type;
        if ( 'contacto' === $post_type ) {
            echo '<style>
                #titlediv { display:none !important; }
                #postdivrich { display:none !important; }
            </style>';
        }
    }
);


/**
 * Cambia "Editar" por "Ver" en la lista de contactos.
 */
add_filter(
    'post_row_actions',
    'quantia_contact_row_actions',
    10,
    2
);

function quantia_contact_row_actions(
    $actions,
    $post
): array {

    if ( 'contacto' === $post->post_type && isset( $actions['edit'] ) ) {
        $actions['edit'] = str_replace( __( 'Edit', 'quantia-hub' ), __( 'Ver', 'quantia-hub' ), $actions['edit'] );
        $actions['edit'] = str_replace( 'Editar', 'Ver', $actions['edit'] );
        $actions['edit'] = str_replace( 'Edit', 'Ver', $actions['edit'] );
    }

    return $actions;
}