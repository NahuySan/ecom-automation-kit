<?php
/**
 * Registra y localiza los scripts para el filtrado AJAX.
 * Se utiliza el hook wp_enqueue_scripts que es el estándar de WordPress.
 */
function eb_register_ajax_filter_scripts() {
    // Seguridad: Solo cargamos el script en las páginas donde es necesario
    if ( ! is_shop() && ! is_product_category() ) {
        return;
    }

    // Encolamos el JS (asegurándote que la ruta sea correcta según tu estructura)
    wp_enqueue_script(
        'eb-ajax-filter', 
        get_template_directory_uri() . '/assets/js/product-filter.js', 
        array('jquery'), // Declaramos la dependencia
        '1.1', 
        true // Cargamos en el footer
    );

    // Localización: Pasamos datos dinámicos al JS sin hardcodear URLs
    wp_localize_script('eb-ajax-filter', 'eb_ajax_params', array(
        'shop_url' => get_permalink( wc_get_page_id( 'shop' ) ),
        'ajax_url' => admin_url( 'admin-ajax.php' )
    ));
}
add_action( 'wp_enqueue_scripts', 'eb_register_ajax_filter_scripts' );