<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WikraSquad</title>
    {{-- CDN TABLER --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/css/tabler.min.css" />
    {{-- FONT-TABLER --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
    {{-- Tambahkan Font Awesome CDN --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    {{-- CDN TAILWIND --}}
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        html, body{
            overflow-x: hidden;
            scroll-behavior: smooth;
            font-family: 'Poppins', sans-serif;
        }
        .font-k2d {
            font-family: 'K2D', sans-serif;
        }
    </style>
    @stack('style')
</head>

<body class="flex min-h-screen">
    {{-- NAVBAR --}}
    @if (Auth::check())
        <x-navbar />
    @endif

    <main class="flex-1 min-w-0 overflow-x-hidden">
        @yield('content')
    </main>

    {{-- <x-footer /> --}}

    {{-- CDN TABLER --}}
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/js/tabler.min.js"></script>

    @stack('script')
</body>

</html>
