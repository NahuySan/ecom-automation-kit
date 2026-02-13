/**
 * Preloader Logic - In Bloom
 */
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        const loader = document.getElementById('flower-animation');
        if (!loader) return;

        // Inicializamos Lottie (la librería ya debe estar cargada)
        const animation = lottie.loadAnimation({
            container: loader,
            renderer: 'svg',
            loop: false,
            autoplay: false,
            path: 'https://lottie.host/37ddcdd4-f32c-458b-9144-02e09850e7bc/SBnRKlPwox.json'
        });

        animation.addEventListener('DOMLoaded', function() {
            animation.setSpeed(1.75);
            animation.goToAndPlay(26, true);
        });

        const MIN_LOAD_TIME = 4000;
        const start = Date.now();

        window.addEventListener('load', () => {
            const timeElapsed = Date.now() - start;
            const delay = Math.max(0, MIN_LOAD_TIME - timeElapsed);

            setTimeout(() => {
                document.body.classList.add('loaded');
            }, delay);
        });
    });
})();