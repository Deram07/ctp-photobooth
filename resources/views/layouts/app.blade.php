<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    @vite([
        'resources/sass/app.scss',
        'resources/js/app.js',
        'resources/css/dashboard.css' // <-- PENAMBAHAN PENTING
    ])
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                {{-- Navbar content for guests can go here if needed --}}
            </div>
        </nav>
        <main class="py-4">
            @yield('content')
        </main>
    </div>

<footer style="text-align: center; padding: 12px; margin-top: 40px; background: #f8f9fa; font-size: 14px; color: #555; border-top: 1px solid #ddd;">
    Dibuat dengan ❤️ oleh <strong>Dede Ramdani</strong> &nbsp;|&nbsp; {{ date('Y') }}
</footer>



</body>
</html>
