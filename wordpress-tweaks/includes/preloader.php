<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Carga de Assets para el Preloader
 */
function ns_enqueue_preloader_assets() {
    if ( ! is_front_page() ) return;

    // Librería Lottie desde CDN
    wp_enqueue_script('lottie-player', 'https://unpkg.com/lottie-web@5.10.2/build/player/lottie.min.js', array(), '5.10.2', true);

    // script personalizado
    wp_enqueue_script('ns-preloader-js', NS_TOOLKIT_URL . 'assets/js/preloader.js', array('lottie-player'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'ns_enqueue_preloader_assets');

/**
 * Inyecta el HTML del preloader
 */
function ns_insert_preloader_html() {
    if ( ! is_front_page() ) return;
    ?>
    <div id="preloader">
        <div id="flower-animation"></div>
    </div>
    <?php
}
add_action('wp_body_open', 'ns_insert_preloader_html');