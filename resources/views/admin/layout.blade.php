<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') | Perpustakaan Cendekia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined" rel="stylesheet">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>[x-cloak]{display:none!important}body{font-family:'Plus Jakarta Sans',sans-serif}h1,h2,h3{font-family:'Playfair Display',serif}</style>
    @stack('styles')
</head>
<body class="min-h-screen bg-[#FAF8F3] text-slate-800 antialiased" x-data="{sidebarOpen:false}">
    @include('admin.components.sidebar')
    <div class="min-h-screen lg:pl-72">
        @include('admin.components.topbar')
        <main class="mx-auto w-full max-w-[1500px] px-4 py-7 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                    <span class="material-symbols-outlined">check_circle</span><span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                    <span class="material-symbols-outlined">error</span><span>{{ session('error') }}</span>
                </div>
            @endif
            @yield('content')
        </main>
        <footer class="border-t border-stone-200 px-6 py-5 text-center text-xs text-slate-400">© {{ date('Y') }} Perpustakaan Cendekia · Admin Panel</footer>
    </div>
    @stack('scripts')
</body>
</html>
