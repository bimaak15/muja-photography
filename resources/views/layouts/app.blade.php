<!doctype html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="@yield('meta_description', 'MujaPhotography - Jasa fotografi profesional untuk wedding, pre-wedding, sesi personal, dan peliputan acara publik di Surabaya.')">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
        <title>@yield('title', 'MujaPhotography') | MujaPhotography</title>

        {{-- Google Fonts: Cormorant Garamond (editorial serif) + Plus Jakarta Sans (body) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400;1,500&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

        @stack('head_styles')

        {{-- Vite (Tailwind) --}}
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        {{-- Page-specific styles --}}
        @stack('page_styles')
    </head>
    <body class="bg-cream font-body text-ink antialiased selection:bg-ink selection:text-cream">
        @yield('content')

        {{-- Skrip tambahan per halaman --}}
        @stack('scripts')
    </body>
</html>
