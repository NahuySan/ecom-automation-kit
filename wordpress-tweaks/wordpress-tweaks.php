<?php
/**
 * Plugin Name: NahuySan Toolkit
 * Description: Colección de snippets  para optimización de e-commerce y automatización.
 * Version: 1.0
 * Author: NahuySan
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Seguridad: prohibir acceso directo

// Definimos constantes para manejar rutas fácilmente
define( 'NS_TOOLKIT_PATH', plugin_dir_path( __FILE__ ) );
define( 'NS_TOOLKIT_URL', plugin_dir_url( __FILE__ ) );

// --- CONFIGURACIÓN GLOBAL DEL TOOLKIT ---
define( 'NS_WHATSAPP_PHONE', '5493743440094' );
define( 'NS_TRANSFER_DISCOUNT', 0.15 ); // 15% de descuento

/**
 * Cargamos los módulos de forma organizada
 */
function ns_load_modules() {
    // 1. Filtro AJAX para productos (In Bloom Style)
    require_once NS_TOOLKIT_PATH . 'includes/product-filter.php';

    // Módulo de Precios y Descuentos
    require_once NS_TOOLKIT_PATH . 'includes/price-discounts.php';

    //Módulo de Preloader
    require_once NS_TOOLKIT_PATH . 'includes/preloader.php';

    // Módulo de Flotante de WhatsApp
    require_once NS_TOOLKIT_PATH . 'includes/whatsapp-float.php'; 

    // Módulo de Reproductor de Música Corchazo
    require_once NS_TOOLKIT_PATH . 'includes/corchazo-player.php';

    // Módulo de Seguridad
    require_once NS_TOOLKIT_PATH . 'includes/security-hardening.php';
}
add_action( 'plugins_loaded', 'ns_load_modules' );