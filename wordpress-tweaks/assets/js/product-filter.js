/**
 * AJAX Product Filter - In Bloom Store
 * Maneja la actualización dinámica del grid de productos de Gutenberg.
 */
(function($) {
    'use strict';

    $(document).ready(function() {
        const $select = $('#product-category-select');
        const $container = $('.wc-block-grid__products');
        const $wrapper = $('.wc-block-product-categories');

        if (!$select.length || !$container.length) return;

        $select.on('change', function() {
            const categoria = $(this).val();
            // Construimos la URL usando el shop_url que viene de PHP
            const url = eb_ajax_params.shop_url + '?product_cat=' + categoria;

            $.ajax({
                url: url,
                type: 'GET',
                beforeSend: function() {
                    $wrapper.addClass('loading');
                    // Opcional: Podés agregar un efecto de fade
                    $container.css('opacity', '0.5');
                },
                success: function(response) {
                    // Buscamos el nuevo grid en la respuesta
                    const nuevosProductos = $(response).find('.wc-block-grid__products').html();
                    
                    if (nuevosProductos) {
                        $container.html(nuevosProductos);
                    } else {
                        $container.html('<p>No se encontraron productos en esta categoría.</p>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error en el filtrado AJAX:', error);
                },
                complete: function() {
                    $wrapper.removeClass('loading');
                    $container.css('opacity', '1');
                }
            });
        });
    });
})(jQuery);