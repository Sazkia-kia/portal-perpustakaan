<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin | Perpustakaan Cendekia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Material+Symbols+Outlined&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body class="min-h-screen bg-[#FAF8F3] text-slate-800 antialiased">

    <div class="flex min-h-screen items-center justify-center px-4 py-12">

        <div class="w-full max-w-md">

            <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 text-classic-navy">
                <span class="material-symbols-outlined text-3xl">local_library</span>
                <span class="text-xl font-bold tracking-tight">Portal Perpustakaan Cendekia</span>
            </a>

            <div class="rounded-2xl border border-stone-200 bg-white p-8 shadow-sm">

                <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Administrasi</p>

                <h1 class="mt-2 text-2xl font-bold text-slate-900">Masuk Admin</h1>

                <p class="mt-1 text-sm text-slate-500">Gunakan akun administrator untuk melanjutkan.</p>

                @if (session('error'))
                    <div class="mt-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                        role="alert">
                        <span class="material-symbols-outlined">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            placeholder="admin@example.com">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                        <input id="password" type="password" name="password" required
                            class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm focus:border-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-300">
                        <span class="material-symbols-outlined text-lg">login</span>
                        Masuk
                    </button>
                </form>

            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                <a href="{{ route('home') }}" class="font-semibold text-classic-navy hover:underline">
                    ← Kembali ke beranda
                </a>
            </p>

        </div>

    </div>

</body>

</html>
