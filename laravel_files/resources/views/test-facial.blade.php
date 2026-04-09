<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Facial (WebRTC)</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: auto; padding: 20px; }
        .success { background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .danger { background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .form-group { margin-bottom: 20px; }
        video, canvas, img { border: 2px solid #ccc; max-width: 100%; border-radius: 5px; margin-top: 10px; }
        button { padding: 10px 15px; margin-top: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Verificación Facial con DeepFace y FastAPI</h1>

    @if ($errors->any())
        <div class="danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(isset($resultado))
        <div class="success">
            <h3>Resultado de la IA:</h3>
            @if(isset($resultado['error']))
                <p><strong>Error:</strong> {{ $resultado['error'] }}</p>
            @else
                <p><strong>Verificado:</strong> {{ $resultado['verified'] ? 'Sí ✅' : 'No ❌' }}</p>
                <p><strong>Distancia:</strong> {{ $resultado['distance'] }}</p>
                <p><strong>Modelo:</strong> {{ $resultado['model'] ?? 'N/A' }}</p>
            @endif
        </div>
    @endif

    <form id="facial-form" action="/test-facial" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label><strong>Paso 1: Sube tu foto de registro (DNI/Referencia):</strong></label><br>
            <input type="file" name="foto_registro" required accept="image/*" style="margin-top: 5px;">
        </div>

        <div class="form-group">
            <label><strong>Paso 2: Captura tu cara ahora:</strong></label><br>
            <small>Usa WebRTC para tomar una foto en vivo.</small><br>
            
            <input type="file" name="foto_webcam" id="foto_webcam" style="display: none;" accept="image/*">
            
            <video id="videoElement" autoplay playsinline style="width: 320px; height: 240px;"></video><br>
            
            <button type="button" id="btn-encender">Encender Cámara</button>
            <button type="button" id="btn-capturar" disabled>Capturar y Verificar</button>
            
            <canvas id="canvasElement" style="display: none; width: 320px; height: 240px;"></canvas>
            <br>
            <img id="preview" style="display:none; width: 320px;" alt="Vista previa de captura">
        </div>
    </form>

    <script>
        const video = document.getElementById('videoElement');
        const canvas = document.getElementById('canvasElement');
        const btnEncender = document.getElementById('btn-encender');
        const btnCapturar = document.getElementById('btn-capturar');
        const fileInput = document.getElementById('foto_webcam');
        const preview = document.getElementById('preview');
        const form = document.getElementById('facial-form');
        let stream = null;

        btnEncender.addEventListener('click', async () => {
            try {
                // Solicita permisos y acceso a la cámara (WebRTC)
                stream = await navigator.mediaDevices.getUserMedia({ video: true });
                video.srcObject = stream;
                btnCapturar.disabled = false;
                btnEncender.disabled = true;
                preview.style.display = 'none';
            } catch (err) {
                alert("Error al acceder a la cámara. Asegúrate de estar en localhost o en https. Error: " + err);
            }
        });

        btnCapturar.addEventListener('click', () => {
            const fileReg = document.querySelector('input[name="foto_registro"]').files;
            if(fileReg.length === 0) {
                alert("¡Sube la foto de registro en el Paso 1 antes de capturar la imagen de la cámara!");
                return;
            }

            if (!stream) {
                alert("Primero enciende la cámara.");
                return;
            }
            
            // Dibujar el video en el canvas
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            // Mostrar el preview
            preview.src = canvas.toDataURL('image/jpeg', 0.9);
            preview.style.display = 'block';

            // Convertir de canvas a Blob para simular el archivo en el formulario
            canvas.toBlob((blob) => {
                const file = new File([blob], 'webcam.jpg', { type: "image/jpeg" });
                
                // Usamos DataTransfer para poder poner el archivo en un input[type=file]
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
                
                // Detener la cámara una vez capturado para liberar hardware
                stream.getTracks().forEach(track => track.stop());

                // Enviar formulario (laravel) automáticamente
                form.submit();
            }, 'image/jpeg', 0.9);
        });
    </script>
</body>
</html>
