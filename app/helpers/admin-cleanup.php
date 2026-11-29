<?php
/**
 * Limpieza del panel de administración.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'quantia_hide_unused_admin_sections', 999 );
function quantia_hide_unused_admin_sections(): void {
    remove_menu_page( 'edit.php' );
    remove_menu_page( 'edit-comments.php' );

    remove_menu_page( 'edit.php?post_type=testimonio' );
    remove_menu_page( 'edit.php?post_type=articulo' );
}

add_action( 'admin_init', 'quantia_block_hidden_admin_urls' );
function quantia_block_hidden_admin_urls(): void {
    global $pagenow;

    $blocked_post_types = array( 'testimonio', 'articulo' );

    if ( 'edit.php' === $pagenow && empty( $_GET['post_type'] ) ) {
        wp_safe_redirect( admin_url() );
        exit;
    }
    if ( 'edit-comments.php' === $pagenow ) {
        wp_safe_redirect( admin_url() );
        exit;
    }
    if ( 'edit.php' === $pagenow && isset( $_GET['post_type'] ) && in_array( $_GET['post_type'], $blocked_post_types, true ) ) {
        wp_safe_redirect( admin_url() );
        exit;
    }
}