<?php
/**
 * Módulo: Botón Flotante de WhatsApp
 * Parte del NahuySan Toolkit
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Registra FontAwesome y los estilos
 */
function ns_whatsapp_assets() {
    // Registramos FontAwesome de forma prolija
    wp_enqueue_style(
        'font-awesome', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', 
        array(), 
        '6.4.0'
    );
}
add_action('wp_enqueue_scripts', 'ns_whatsapp_assets');

/**
 * Inyecta el botón en el footer usando la configuración global
 */
function ns_insert_whatsapp_button() {
    // Traemos el número definido en toolkit.php
    $phone = defined('NS_WHATSAPP_PHONE') ? NS_WHATSAPP_PHONE : '';

    // Si no hay número, no pintamos nada en el HTML para no exponer el link vacío
    if ( empty( $phone ) ) {
        return; 
    }

    $message = urlencode("¡Hola! Vengo desde la web y quería hacer una consulta.");
    ?>
    <a href="https://wa.me/<?php echo esc_attr( $phone ); ?>?text=<?php echo $message; ?>" 
       class="ns-whatsapp-float" 
       target="_blank" 
       rel="noopener" 
       aria-label="Contactanos por WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    <?php
}
add_action('wp_footer', 'ns_insert_whatsapp_button');