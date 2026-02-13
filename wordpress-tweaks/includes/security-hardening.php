<?php
/**
 * Módulo: Seguridad y Limpieza (Hardening)
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * 1. Ocultar la versión de WordPress
 * Evita que los bots sepan qué vulnerabilidades explotar.
 */
add_filter('the_generator', '__return_empty_string');

/**
 * 2. Desactivar XML-RPC
 * El punto #1 de ataques de fuerza bruta en WordPress.
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * 3. Eliminar información técnica de las cabeceras
 */
function ns_remove_wp_headers() {
    remove_action('wp_head', 'rsd_link'); // Elimina link para edición externa
    remove_action('wp_head', 'wlwmanifest_link'); // Elimina soporte para Windows Live Writer
    remove_action('wp_head', 'wp_shortlink_wp_head'); // Elimina shortlinks
}
add_action('init', 'ns_remove_wp_headers');

/**
 * 4. Desactivar el editor de archivos desde el dashboard
 * Si un atacante entra al admin, no podrá modificar el código de los plugins.
 */
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
    define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * 5. Bloqueo de enumeración de usuarios
 * Evita que pongan "/?author=1" y vean tu nombre de usuario.
 */
if ( ! is_admin() ) {
    if ( preg_match('/author=([0-9]*)/i', $_SERVER['QUERY_STRING']) ) {
        wp_safe_redirect( home_url() );
        exit;
    }
}