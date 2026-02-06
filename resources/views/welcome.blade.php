<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PoC Laravel Pusher</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Figtree', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f3f4f6; }
        .card { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .status { color: #10b981; font-weight: bold; }
    </style>
</head>


{{-- <body>
    <div class="card">
        <h1>Prueba de Concepto: WebSockets</h1>
        <p>Estado de conexión: <span id="status" style="color: #6b7280;">Conectando...</span></p>
        <p>Los mensajes aparecerán en un <strong>alert</strong>.</p>
    </div>


<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

    <script>

        Pusher.logToConsole = true;


        const pusher = new Pusher('20cfdc419d6f1d585ab5', {
            cluster: 'sa1',
            forceTLS: true
        });

        const statusEl = document.getElementById('status');

        // Verificar conexión
        pusher.connection.bind('connected', function() {
            statusEl.innerText = '✅ Conectado a Pusher';
            statusEl.style.color = '#10b981';
            console.log('✅ Conexión establecida');
        });

        // Suscribirse al canal (DEBE COINCIDIR CON TU EVENTO EN PHP)
        const channel = pusher.subscribe('prueba-canal');

        // Escuchar el evento (Laravel envía el namespace completo por defecto)
        channel.bind('App\\Events\\TestEvent', function(data) {
            console.log('¡Evento recibido!', data);
            alert('Mensaje desde Laravel: ' + data.message);
        });
    </script>
</body> --}}

<body>
    <div id="app">
        <h1>PoC con Laravel Echo y Vite</h1>
        <p id="status">Esperando conexión...</p>
    </div>

<script type="module">
    window.enviar = function() {
        const input = document.getElementById('input-texto');
        const texto = input.value;

        if(texto === "") return;

        fetch('/enviar-comentario', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Laravel requiere esto por seguridad
            },
            body: JSON.stringify({ texto: texto }) // "texto" debe coincidir con $request->input('texto')
        })
        .then(response => response.json())
        .then(data => console.log("Servidor responde:", data))
        .catch(error => console.error("Error:", error));

        input.value = '';
    }

    window.addEventListener('load', () => {
        window.Echo.channel('muro-comentarios')
            .listen('NuevoComentario', (e) => {
                const lista = document.getElementById('hilo-comentarios');
                lista.innerHTML += `<p><strong>Mensaje:</strong> ${e.comentario}</p>`;
            });
    });
</script>
</body>


</html>
