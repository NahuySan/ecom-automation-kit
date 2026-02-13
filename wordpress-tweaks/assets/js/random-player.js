document.addEventListener('DOMContentLoaded', function() {
    // Recibimos la lista desde PHP vía wp_localize_script
    const listaCanciones = ns_player_data.songs || [];
    if (listaCanciones.length === 0) return;

    const reproductor = document.getElementById('ns-reproductor-oculto');
    const boton = document.getElementById('ns-boton-music');
    const icono = boton.querySelector('i');
    
    let cancionActualIndex = -1;

    function cargarCancionAleatoria() {
        let nuevoIndice;
        if (listaCanciones.length > 1) {
            do {
                nuevoIndice = Math.floor(Math.random() * listaCanciones.length);
            } while (nuevoIndice === cancionActualIndex);
        } else {
            nuevoIndice = 0;
        }
        cancionActualIndex = nuevoIndice;
        reproductor.src = listaCanciones[cancionActualIndex];
    }

    cargarCancionAleatoria();

    boton.addEventListener('click', function(e) {
        e.preventDefault();
        if (reproductor.paused) {
            reproductor.play().then(() => {
                icono.classList.replace('fa-play', 'fa-pause');
                icono.style.marginLeft = "0"; 
            }).catch(err => console.error('Error Audio:', err));
        } else {
            reproductor.pause();
            icono.classList.replace('fa-pause', 'fa-play');
            icono.style.marginLeft = "4px";
        }
    });

    reproductor.addEventListener('ended', function() {
        cargarCancionAleatoria();
        reproductor.play();
    });
});