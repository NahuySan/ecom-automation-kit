<?php
function ns_enqueue_product_filter() {
    // Solo en tienda o categorías de WooCommerce
    if ( ! is_shop() && ! is_product_category() ) return;

    wp_enqueue_script(
        'ns-product-filter',
        NS_TOOLKIT_URL . 'assets/js/product-filter.js',
        array('jquery'),
        '1.1',
        true
    );

    wp_localize_script('ns-product-filter', 'eb_ajax_params', array(
        'shop_url' => get_permalink( wc_get_page_id( 'shop' ) )
    ));
}
add_action( 'wp_enqueue_scripts', 'ns_enqueue_product_filter' );