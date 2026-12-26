@php
    $navItems = [
        [
            'label' => 'Beranda',
            'url' => route('home'),
            'active' => request()->routeIs('home'),
        ],
        [
            'label' => 'Katalog Buku',
            'url' => route('books.index'),
            'active' => request()->routeIs('books.*'),
        ],
        [
            'label' => 'Program Studi',
            'url' => route('program-studi'),
            'active' => request()->routeIs('program-studi'),
        ],
        [
            'label' => 'Fasilitas',
            'url' => route('fasilitas'),
            'active' => request()->routeIs('fasilitas'),
        ],
        [
            'label' => 'Berita & Pengumuman',
            'url' => route('news.index'),
            'active' => request()->routeIs('news.*', 'announcements.*'),
        ],
        [
            'label' => 'Kontak',
            'url' => route('kontak'),
            'active' => request()->routeIs('kontak'),
        ],
    ];
@endphp

<!-- TOP UTILITY BAR -->
<div class="hidden md:block bg-deep-navy text-white border-b border-classic-navy">
    <div class="max-w-7xl mx-auto px-4 py-2 flex justify-between items-center gap-4 text-xs">

        <div class="flex flex-wrap items-center gap-3 text-gray-300">
            <span>Senin–Jumat: 07.30–21.00 WIB · Sabtu: 08.00–16.00 WIB</span>
            <span class="text-muted-blue">|</span>
            <a href="mailto:perpustakaan@cendekia.ac.id" class="hover:text-white transition">
                perpustakaan@cendekia.ac.id
            </a>
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('kontak') }}" class="text-gray-300 hover:text-white transition">
                Layanan Bantuan
            </a>
            <span class="text-muted-blue">|</span>
            <a href="{{ route('admin.login') }}" class="text-white hover:text-gray-300 transition">
                Portal Admin
            </a>
        </div>

    </div>
</div>

<!-- MAIN NAVBAR -->
<header class="sticky top-0 z-50 bg-deep-navy text-white shadow-lg" x-data="{ mobileOpen: false }"
    @keydown.escape.window="mobileOpen = false">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="min-h-[76px] flex items-center justify-between gap-4">

            <!-- BRAND -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">

                <div
                    class="w-10 h-10 rounded-lg bg-classic-navy border border-muted-blue flex items-center justify-center">

                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">

                        <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v18H6.5A2.5 2.5 0 0 1 4 18.5z" />
                        <path d="M4 18.5A2.5 2.5 0 0 1 6.5 16H20" />
                        <path d="M9 7h7M9 10h7" />

                    </svg>

                </div>

                <div>
                    <div class="font-headline text-base sm:text-lg font-bold leading-tight">
                        Perpustakaan Cendekia
                    </div>
                    <div class="text-xs text-gray-300 mt-1">
                        Universitas Cendekia Nusantara
                    </div>
                </div>

            </a>

            <!-- DESKTOP NAVIGATION -->
            <nav class="hidden lg:flex items-center gap-4 xl:gap-5" aria-label="Navigasi utama">

                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}" @if ($item['active']) aria-current="page" @endif
                        class="nav-link py-2 text-sm font-semibold border-b-2 transition-colors
                        {{ $item['active']
                            ? 'text-white border-white'
                            : 'text-gray-300 border-transparent hover:text-white hover:border-muted-blue' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

            </nav>

            <!-- ACTION BUTTON -->
            <div class="hidden sm:flex items-center">

                <a href="{{ url('/book-requests/create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-classic-navy border border-muted-blue text-white text-sm font-semibold hover:bg-muted-blue transition">
                    Usulkan Buku

                </a>

            </div>

            <!-- MOBILE BUTTON -->
            <button type="button" @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen.toString()"
                aria-label="Toggle navigasi"
                class="lg:hidden w-10 h-10 rounded-lg bg-classic-navy border border-muted-blue flex items-center justify-center hover:bg-muted-blue transition">

                <span class="material-symbols-outlined" x-text="mobileOpen ? 'close' : 'menu'"></span>

            </button>

        </div>

    </div>

    <!-- MOBILE NAVIGATION -->
    <nav x-cloak x-show="mobileOpen" x-transition class="lg:hidden border-t border-classic-navy bg-deep-navy px-4 py-4"
        aria-label="Navigasi mobile">

        <div class="max-w-7xl mx-auto flex flex-col gap-2">

            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}" @click="mobileOpen = false"
                    class="px-4 py-3 rounded-lg text-sm font-semibold transition
                    {{ $item['active'] ? 'bg-classic-navy text-white' : 'text-gray-300 hover:bg-classic-navy hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="border-t border-classic-navy mt-3 pt-3 flex flex-col gap-2">

                <a href="{{ url('/book-requests/create') }}"
                    class="px-4 py-3 rounded-lg bg-white text-deep-navy font-semibold text-sm text-center hover:bg-gray-200 transition">
                    Usulkan Buku
                </a>

                <a href="{{ route('admin.login') }}"
                    class="px-4 py-3 rounded-lg border border-muted-blue text-white text-sm text-center hover:bg-classic-navy transition">
                    Portal Admin
                </a>

            </div>

        </div>

    </nav>

</header>

<style>
    [x-cloak] {
        display: none !important;
    }

    .nav-link {
        position: relative;
        white-space: nowrap;
    }
</style>
