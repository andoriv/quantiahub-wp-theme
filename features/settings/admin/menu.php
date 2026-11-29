<?php
/**
 * Settings administration menu.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'quantia_settings_admin_menu', 5 );
function quantia_settings_admin_menu(): void {
    
    add_submenu_page(
        'quantia-hub',
        __( 'Configuración', 'quantia-hub' ),
        __( 'Configuración', 'quantia-hub' ),
        'manage_options',
        'quantia-settings',
        'quantia_settings_page_calculator'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Calculadora', 'quantia-hub' ),
        __( 'Calculadora', 'quantia-hub' ),
        'manage_options',
        'quantia-settings',
        'quantia_settings_page_calculator'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Beneficios del Home', 'quantia-hub' ),
        __( 'Beneficios del Home', 'quantia-hub' ),
        'manage_options',
        'quantia-settings-benefits',
        'quantia_settings_page_benefits'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Fondos', 'quantia-hub' ),
        __( 'Fondos', 'quantia-hub' ),
        'manage_options',
        'quantia-settings-funds',
        'quantia_settings_page_funds'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Perfiles', 'quantia-hub' ),
        __( 'Perfiles', 'quantia-hub' ),
        'manage_options',
        'quantia-settings-profiles',
        'quantia_settings_page_profiles'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Datos del producto', 'quantia-hub' ),
        __( 'Datos del producto', 'quantia-hub' ),
        'manage_options',
        'quantia-settings-product-data',
        'quantia_settings_page_product_data'
    );

    add_submenu_page(
        'quantia-settings',
        __( 'Aprende · Conceptos', 'quantia-hub' ),
        __( 'Aprende · Conceptos', 'quantia-hub' ),
        'manage_options',
        'quantia-settings-learn',
        'quantia_settings_page_learn'
    );
}