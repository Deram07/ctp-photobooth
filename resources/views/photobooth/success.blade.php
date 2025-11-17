<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih! - Photobooth CTP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            background: linear-gradient(135deg, #a8dadc 0%, #457b9d 100%); /* Gradien latar belakang yang menarik */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            color: #333; /* Warna teks default */
        }

        .success-container {
            background: rgba(255, 255, 255, 0.98); /* Sedikit transparan untuk efek blur jika ada background image */
            border-radius: 20px; /* Radius lebih besar untuk kesan modern */
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2); /* Bayangan yang lebih dalam */
            padding: 50px; /* Padding lebih besar */
            width: 90%;
            max-width: 550px; /* Lebar maksimum yang pas */
            box-sizing: border-box;
            transform: translateY(-20px); /* Sedikit efek masuk */
            animation: fadeInScale 0.8s ease-out forwards; /* Animasi saat muncul */
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .icon-check {
            font-size: 5em; /* Ukuran ikon lebih besar */
            color: #28a745; /* Warna hijau cerah untuk ikon sukses */
            margin-bottom: 25px;
            animation: bounceIn 1s ease-out; /* Animasi ikon */
        }

        @keyframes bounceIn {
            0% { transform: scale(0.1); opacity: 0; }
            60% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(1); }
        }

        .success-container h2 {
            color: #28a745; /* Warna hijau senada dengan ikon */
            font-size: 3.2em; /* Ukuran judul lebih besar */
            margin-bottom: 15px;
            font-weight: 700;
        }

        .success-container p {
            color: #555;
            font-size: 1.15em; /* Ukuran teks lebih besar */
            line-height: 1.7;
            margin-bottom: 35px;
            max-width: 450px; /* Batasi lebar teks agar mudah dibaca */
            margin-left: auto;
            margin-right: auto;
        }

        .btn-home {
            display: inline-block;
            text-decoration: none;
            padding: 18px 45px; /* Padding tombol lebih besar */
            background-color: #007bff; /* Warna biru konsisten */
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.25em; /* Ukuran teks tombol lebih besar */
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4); /* Bayangan tombol */
        }

        .btn-home:hover {
            background-color: #0056b3;
            transform: translateY(-3px) scale(1.02); /* Efek hover lebih menonjol */
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.6);
        }
    </style>
</head>
<body>
    <div class="success-container">
        <i class="fas fa-check-circle icon-check"></i> <h2>Terima Kasih!</h2>
        <p>Foto Anda berhasil diunggah dan sedang diproses. Foto akhir akan segera dikirimkan ke alamat email yang Anda berikan. Kami harap Anda menikmati pengalaman ini!</p>
        <a href="{{ route('landing') }}" class="btn-home">
            Kembali ke Beranda
        </a>
    </div>

<x-footer />


</body>
</html>
