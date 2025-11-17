document.addEventListener("DOMContentLoaded", () => {
    const video = document.getElementById("video-feed");
    const canvas = document.getElementById("canvas-output");
    const photoPreview = document.getElementById("photo-preview");
    const templateOverlay = document.getElementById("template-overlay");
    const captureBtn = document.getElementById("capture-btn");
    const retakeBtn = document.getElementById("retake-btn");
    const sendBtn = document.getElementById("send-btn");

    let stream = null;

    // Fungsi untuk mendapatkan token CSRF
    const getCsrfToken = () =>
        document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

    // Inisialisasi awal tombol (dinonaktifkan saat memuat)
    captureBtn.disabled = true;
    captureBtn.textContent = "Memuat Kamera...";

    // 1. Mulai Kamera (WebRTC)
    async function startCamera() {
        try {
            // Menggunakan 'user' (kamera depan). Jika gagal, coba ganti ke 'environment' (belakang)
            const constraints = { video: { facingMode: "user" }, audio: false };
            stream = await navigator.mediaDevices.getUserMedia(constraints);

            video.srcObject = stream;
            video.play();

            // Kamera berhasil dimuat
            captureBtn.disabled = false;
            captureBtn.textContent = "Ambil Foto!";

            // Atur ulang tampilan ke mode kamera
            photoPreview.style.display = "none";
            video.style.display = "block";
            templateOverlay.style.display = "block";
        } catch (err) {
            console.error("Gagal mengakses kamera:", err);

            let errorMessage = "Gagal mengakses kamera. ";

            // Klasifikasi jenis error untuk pesan yang lebih informatif
            if (
                err.name === "NotAllowedError" ||
                err.name === "SecurityError"
            ) {
                errorMessage +=
                    "Izin kamera DITOLAK. Silakan klik ikon kunci/kamera di bilah URL dan izinkan akses.";
            } else if (err.name === "NotFoundError") {
                errorMessage += "Kamera tidak ditemukan pada perangkat ini.";
            } else if (
                err.name === "NotReadableError" ||
                err.name === "AbortError"
            ) {
                errorMessage += "Kamera sedang digunakan oleh aplikasi lain.";
            } else {
                errorMessage += "Terjadi kesalahan tak terduga: " + err.name;
            }

            alert(errorMessage);

            // Nonaktifkan tombol capture
            captureBtn.disabled = true;
            captureBtn.textContent = "Kamera Gagal Dimuat";
        }
    }

    // 2. Ambil Foto dan Gabungkan (Canvas)
    captureBtn.addEventListener("click", () => {
        if (!stream) return; // Keluar jika stream tidak ada

        // Sesuaikan canvas dengan dimensi video feed
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const ctx = canvas.getContext("2d");

        // Langkah A: Gambar Video Feed (Latar Belakang)
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        // Langkah B: Gambar Template Overlay (Di Atas Latar Belakang)
        ctx.drawImage(templateOverlay, 0, 0, canvas.width, canvas.height);

        // Hentikan stream kamera saat foto diambil
        stream.getTracks().forEach((track) => track.stop());

        // Tampilkan Preview Hasil
        const imageDataURL = canvas.toDataURL("image/png");
        photoPreview.src = imageDataURL;

        // Ganti Tampilan
        photoPreview.style.display = "block";
        video.style.display = "none";
        templateOverlay.style.display = "none";

        // Ganti Tombol Kontrol
        captureBtn.style.display = "none";
        retakeBtn.style.display = "block";
        sendBtn.style.display = "block";
    });

    // 3. Ulangi Foto (Retake)
    retakeBtn.addEventListener("click", () => {
        captureBtn.style.display = "block";
        retakeBtn.style.display = "none";
        sendBtn.style.display = "none";

        startCamera(); // Mulai kamera lagi
    });

    // 4. Kirim Foto ke Backend
    sendBtn.addEventListener("click", async () => {
        sendBtn.disabled = true;
        sendBtn.textContent = "Mengirim... Mohon Tunggu";

        const imageData = canvas.toDataURL("image/png");

        try {
            const response = await fetch("/upload-photo", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": getCsrfToken(),
                },
                body: JSON.stringify({ image: imageData }),
            });

            const result = await response.json();

            if (result.success) {
                alert(
                    "Foto berhasil diproses! Akan segera dikirim ke email Anda."
                );
                window.location.href = result.redirect;
            } else {
                alert("Pengiriman gagal: " + result.message);
                sendBtn.disabled = false;
                sendBtn.textContent = "Kirim ke Email";
            }
        } catch (error) {
            console.error("Error saat mengirim data:", error);
            alert("Terjadi kesalahan koneksi atau server. Silakan coba lagi.");
            sendBtn.disabled = false;
            sendBtn.textContent = "Kirim ke Email";
        }
    });

    // Mulai alur kamera saat halaman dimuat
    startCamera();
});
