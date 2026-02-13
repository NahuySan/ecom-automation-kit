<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Carga de assets y paso de datos de canciones
 */
function ns_corchazo_player_assets() {
    wp_enqueue_script(
        'ns-corchazo-js',
        NS_TOOLKIT_URL . 'assets/js/corchazo-player.js',
        array(),
        '1.0.0',
        true
    );

    // Pasamos la lista de canciones de PHP a JS de forma segura, incluye las tuyas
    $lista_canciones = [

        'https://freepd.com/music/Epic%20Industrial%20Rock.mp3'

        // 'https://corchazo.com.ar/wp-content/uploads/2025/11/04-Motorhead-CORCHAZO.mp3',
        // 'https://corchazo.com.ar/wp-content/uploads/2025/11/03-Leonidas-CORCHAZO.mp3',
        // 'https://corchazo.com.ar/wp-content/uploads/2025/11/02-Laca-CORCHAZO.mp3',
        // 'https://corchazo.com.ar/wp-content/uploads/2026/01/Mufasa-Corchazo.mp3'
    ];

    wp_localize_script('ns-corchazo-js', 'ns_player_data', [
        'songs' => $lista_canciones
    ]);
}
add_action('wp_enqueue_scripts', 'ns_corchazo_player_assets');

/**
 * HTML del reproductor
 */
function ns_insert_corchazo_player() {
    ?>
    <audio id="ns-reproductor-oculto"></audio>
    <a href="#" id="ns-boton-music" class="ns-music-float" aria-label="Reproducir música de Corchazo">
        <i class="fas fa-play" style="margin-left: 4px;"></i>
    </a>
    <?php
}
add_action('wp_footer', 'ns_insert_corchazo_player');