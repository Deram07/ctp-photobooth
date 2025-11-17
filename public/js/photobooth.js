document.addEventListener("DOMContentLoaded", () => {
    const video = document.getElementById("video-feed");
    const canvas = document.getElementById("canvas-output");
    const photoPreview = document.getElementById("photo-preview");
    const templateOverlay = document.getElementById("template-overlay");
    const captureBtn = document.getElementById("capture-btn");
    const retakeBtn = document.getElementById("retake-btn");
    const sendBtn = document.getElementById("send-btn");

    let stream = null;

    const getCsrfToken = () =>
        document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

    // Matikan tombol ambil foto hingga kamera siap
    captureBtn.disabled = true;
    captureBtn.textContent = "Memuat Kamera...";

    async function startCamera() {
        try {
            // Periksa apakah ada stream kamera yang aktif, jika ada hentikan dulu
            if (stream) {
                stream.getTracks().forEach((track) => track.stop());
            }

            const constraints = { video: { facingMode: "user" }, audio: false };
            stream = await navigator.mediaDevices.getUserMedia(constraints);

            video.srcObject = stream;
            video.play();

            // Tampilkan elemen yang benar
            video.style.display = "block";
            templateOverlay.style.display = "block";
            photoPreview.style.display = "none";

            // Aktifkan kembali tombol setelah kamera siap
            captureBtn.disabled = false;
            captureBtn.textContent = "Ambil Foto!";
            captureBtn.style.display = "block";
            retakeBtn.style.display = "none";
            sendBtn.style.display = "none";
        } catch (err) {
            console.error("Gagal mengakses kamera:", err);

            let errorMessage = "Gagal mengakses kamera. ";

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

            captureBtn.disabled = true;
            captureBtn.textContent = "Kamera Gagal Dimuat";
        }
    }

    captureBtn.addEventListener("click", () => {
        if (!stream) return;

        // Atur ukuran kanvas sesuai dengan video
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const ctx = canvas.getContext("2d");

        // Menggambar video ke kanvas dengan efek mirroring (cermin)
        ctx.save(); // Simpan kondisi kanvas saat ini
        ctx.scale(-1, 1); // Balik secara horizontal
        ctx.drawImage(video, -canvas.width, 0, canvas.width, canvas.height);
        ctx.restore(); // Kembalikan kondisi kanvas ke semula

        // Menggambar overlay ke kanvas di atas video
        ctx.drawImage(templateOverlay, 0, 0, canvas.width, canvas.height);

        // Hentikan stream kamera setelah foto diambil
        stream.getTracks().forEach((track) => track.stop());

        const imageDataURL = canvas.toDataURL("image/png");
        photoPreview.src = imageDataURL;

        // Tampilkan foto hasil dan sembunyikan video
        photoPreview.style.display = "block";
        video.style.display = "none";
        templateOverlay.style.display = "none";

        // Tampilkan tombol ulangi dan kirim, sembunyikan tombol ambil foto
        captureBtn.style.display = "none";
        retakeBtn.style.display = "block";
        sendBtn.style.display = "block";
    });

    retakeBtn.addEventListener("click", () => {
        startCamera(); // Panggil kembali fungsi untuk memulai kamera
    });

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

    // Jalankan kamera saat halaman dimuat
    startCamera();
});
