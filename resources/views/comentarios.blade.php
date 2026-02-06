<!DOCTYPE html>
<html>
<head>
    <title>Prueba Comentarios</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <div id="hilo-comentarios" style="border: 1px solid #ccc; padding: 10px; height: 200px; overflow-y: scroll; background: #f9f9f9;">
    </div>

    <input type="text" id="input-texto" placeholder="Escribe algo...">
    <button id="btn-enviar">Enviar</button>

    <script type="module">
  window.addEventListener('load', () => {
    if (typeof window.Echo !== 'undefined') {
        console.log("✅ Echo cargado correctamente");

window.Echo.channel('muro-comentarios')
    .listen('NuevoComentario', (e) => { // Sin punto
        console.log('¡EVENTO CAPTURADO!', e);
                const lista = document.getElementById('hilo-comentarios');

                // Agregamos el contenido
                lista.innerHTML += `<p><strong>Alguien dijo:</strong> ${e.comentario}</p>`;
                lista.scrollTop = lista.scrollHeight;
            });
    }
});

        // Manejo del botón enviar
        document.getElementById('btn-enviar').addEventListener('click', function() {
            const texto = document.getElementById('input-texto').value;

            if(!texto) return alert("Escribe algo");

            fetch('/enviar-comentario', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ texto: texto })
            })
            .then(res => res.json())
            .then(data => console.log("Servidor responde:", data))
            .catch(err => console.error("Error al enviar:", err));

            document.getElementById('input-texto').value = '';
        });
    </script>
    <?php  Log::info('Mensaje')  ?>
</body>
</html>
