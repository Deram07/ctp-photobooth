<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Foto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f0f2f5;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
    }
    .main-card {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 500px;
        text-align: center;
    }
    #camera-container {
        position: relative;
        width: 400px;
        height: 500px; /* Aspek rasio potret */
        margin: auto;
        border-radius: 10px;
        overflow: hidden;
        background-color: #333;
    }
    /* Kamera dan hasil foto akan mengisi seluruh kontainer */
    #camera, #photo-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleX(-1); /* Menghilangkan efek cermin */
    }
    /* Bingkai akan ditumpuk di atasnya */
    #overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url('{{ asset('storage/' . $template->path) }}');
        background-size: 100% 100%; /* Memastikan bingkai pas dengan kontainer */
        background-repeat: no-repeat;
        background-position: center;
        pointer-events: none; /* Agar tidak menghalangi interaksi */
    }
    .hidden { display: none; }
</style>
</head>
<body>
    <div class="main-card">
        <h1>Ambil Kenang-kenangan Anda</h1>
        <p class="text-muted">Template terpilih: **{{ $template->type }}**</p>

        <div id="camera-container">
            <video id="camera" autoplay playsinline></video>
            <canvas id="canvas" class="hidden"></canvas>
            <img id="photo-preview" class="hidden" alt="Hasil Foto">
            <div id="overlay"></div>
        </div>

        <div class="d-grid gap-2 mt-4">
            <button id="capture-btn" class="btn btn-primary btn-lg">Ambil Foto!</button>
            <button id="recapture-btn" class="btn btn-secondary hidden">Ulangi</button>
            <button id="submit-btn" class="btn btn-success hidden" disabled>Mengirim...</button>
        </div>
    </div>

    <script>
        const cameraFeed = document.getElementById('camera');
        const canvas = document.getElementById('canvas');
        const photoPreview = document.getElementById('photo-preview');
        const captureBtn = document.getElementById('capture-btn');
        const recaptureBtn = document.getElementById('recapture-btn');
        const submitBtn = document.getElementById('submit-btn');

        let stream;

        // 1. Start Camera
        async function startCamera() {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
                cameraFeed.srcObject = stream;
            } catch (err) {
                console.error("Error accessing camera: ", err);
                alert('Tidak bisa mengakses kamera. Pastikan Anda memberikan izin.');
            }
        }

        // 2. Capture Photo
        captureBtn.addEventListener('click', () => {
            canvas.width = cameraFeed.videoWidth;
            canvas.height = cameraFeed.videoHeight;
            const context = canvas.getContext('2d');
            context.drawImage(cameraFeed, 0, 0, canvas.width, canvas.height);

            const dataUrl = canvas.toDataURL('image/png');
            photoPreview.src = dataUrl;

            // Switch view
            cameraFeed.classList.add('hidden');
            photoPreview.classList.remove('hidden');

            // Switch buttons
            captureBtn.classList.add('hidden');
            recaptureBtn.classList.remove('hidden');
            submitBtn.classList.remove('hidden');
            submitBtn.disabled = false;
        });

        // 3. Recapture
        recaptureBtn.addEventListener('click', () => {
            // Switch view
            photoPreview.classList.add('hidden');
            cameraFeed.classList.remove('hidden');

            // Switch buttons
            recaptureBtn.classList.add('hidden');
            submitBtn.classList.add('hidden');
            captureBtn.classList.remove('hidden');
            submitBtn.disabled = true;
        });

        // 4. Submit Photo
        submitBtn.addEventListener('click', async () => {
            submitBtn.disabled = true;
            submitBtn.innerText = 'Sedang Memproses...';

            const base64Image = photoPreview.src;

            try {
                const response = await fetch('{{ route("upload.photo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ image: base64Image })
                });

                const result = await response.json();

                if (result.success) {
                    window.location.href = result.redirect;
                } else {
                    alert('Pengiriman gagal. ' + (result.message || 'Silakan coba lagi.'));
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Mengirim...';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan. Silakan periksa koneksi Anda dan coba lagi.');
                submitBtn.disabled = false;
                submitBtn.innerText = 'Mengirim...';
            }
        });

        startCamera();
    </script>

<x-footer />


</body>
</html>
