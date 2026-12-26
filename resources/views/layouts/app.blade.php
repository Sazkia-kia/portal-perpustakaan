
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Perpustakaan Cendekia')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 text-slate-800 antialiased">

    {{-- Navbar hanya untuk halaman publik --}}
    @unless(request()->routeIs('admin.*'))
        @include('components.navbar')
    @endunless

    {{-- Main Content --}}
    <main class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- Footer hanya untuk halaman publik --}}
    @unless(request()->routeIs('admin.*'))
        @include('components.footer')
    @endunless

    @stack('scripts')

</body>
</html>
