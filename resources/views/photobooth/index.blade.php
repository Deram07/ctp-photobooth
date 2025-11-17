<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photobooth Cimahi Techno Park</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .landing-container {
            position: relative;
            width: 90%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-align: center;
            padding: 30px;
            box-sizing: border-box;
        }

        .hero-image {
            width: 100%;
            height: 300px;
            background-image: url('{{ asset("images/ctp.jpg") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .content {
            padding: 0 20px;
        }

        .content h1 {
            color: #007bff;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .content p {
            color: #555;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn-start {
            display: inline-block;
            text-decoration: none;
            width: 100%;
        }

        .btn-start button {
            padding: 15px 40px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
        }

        .btn-start button:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }

        /* Tambahkan CSS untuk tombol dashboard di sini */
        .btn-dashboard {
            display: inline-block;
            text-decoration: none;
            color: #007bff;
            border: 2px solid #007bff;
            border-radius: 50px;
            padding: 12px 30px;
            font-size: 1em;
            font-weight: bold;
            margin-top: 15px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .btn-dashboard:hover {
            background-color: #007bff;
            color: white;
        }

        @media (min-width: 768px) {
            .landing-container {
                flex-direction: row;
                text-align: left;
                padding: 0;
            }

            .hero-image {
                width: 50%;
                height: auto;
                border-radius: 15px 0 0 15px;
                margin-bottom: 0;
            }

            .content {
                width: 50%;
                padding: 40px;
            }
        }
    </style>
</head>

<body>
    <div class="landing-container">
        <div class="hero-image"></div>

        <div class="content">
            <h1>Selamat Datang di Cimahi Techno Park</h1>
            <p>Dapatkan kenang-kenangan digital Anda dengan Photobooth spesial kami! Cimahi Techno Park (CTP) adalah pusat inovasi dan teknologi di Cimahi...</p>

            <a href="{{ route('form') }}" class="btn-start">
                <button>START</button>
            </a>

            <a href="{{ route('dashboard') }}" class="btn-dashboard">
                Lihat Dashboard
            </a>
        </div>
    </div>

<x-footer />


</body>
</html>
