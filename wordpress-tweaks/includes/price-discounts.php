<?php
/**
 * Módulo: Descuentos por Transferencia
 * Parte del NahuySan Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Registramos el CSS del toolkit (si no se cargó en otro módulo)
 */
function ns_enqueue_toolkit_styles() {
    wp_enqueue_style(
        'ns-toolkit-css',
        NS_TOOLKIT_URL . 'assets/css/toolkit-styles.css',
        array(),
        '1.0.1'
    );
}
add_action( 'wp_enqueue_scripts', 'ns_enqueue_toolkit_styles' );

/**
 * Agregamos el texto de descuento por transferencia dinámico
 */
add_filter('woocommerce_get_price_html', 'ns_add_transfer_discount_text', 20, 2);

function ns_add_transfer_discount_text($price_html, $product) {
    // Filtros de exclusión
    if (has_term('gift-cards', 'product_cat', $product->get_id())) return $price_html;
    if ($product->is_on_sale()) return $price_html;

    // Traemos la configuración global (Fallback al 15% si no está definida)
    $descuento_decimal = defined('NS_TRANSFER_DISCOUNT') ? NS_TRANSFER_DISCOUNT : 0.15;
    
    $precio = (float) $product->get_price();
    $precio_transferencia = $precio * (1 - $descuento_decimal);

    // Convertimos el decimal (0.15) a entero (15) para el texto
    $porcentaje_texto = $descuento_decimal * 100;

    $mensaje = sprintf(
        '<span class="ns-transfer-discount">%d%% OFF transferencias: %s</span>',
        $porcentaje_texto,
        wc_price($precio_transferencia)
    );

    return $price_html . $mensaje;
}