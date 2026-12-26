<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Detail Buku - Portal Perpustakaan Cendekia</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      /** @type {import('tailwindcss').Config} */
      globalThis.tailwind = globalThis.tailwind || {};
      globalThis.tailwind.config = {
        darkMode: 'class',
        theme: {
          extend: {
            colors: {
              'deep-navy': '#0F172A',
              'classic-navy': '#1E3A5F',
              'muted-blue': '#334E68',
              'soft-gray': '#E5E7EB',
              'light-gray': '#F3F4F6',
              'pure-white': '#FFFFFF',
              'primary': '#1E3A5F',
              'on-primary': '#FFFFFF',
              'primary-container': '#E2E8F0',
              'on-primary-container': '#0F172A',
              'secondary': '#334E68',
              'on-secondary': '#FFFFFF',
              'secondary-container': '#DCE5EE',
              'on-secondary-container': '#0F172A',
              'tertiary': '#0F172A',
              'on-tertiary': '#FFFFFF',
              'tertiary-container': '#F3F4F6',
              'on-tertiary-container': '#0F172A',
              'surface': '#F3F4F6',
              'surface-container-lowest': '#FFFFFF',
              'surface-container-low': '#F3F4F6',
              'surface-container': '#E5E7EB',
              'surface-container-high': '#D1D5DB',
              'on-surface': '#0F172A',
              'on-surface-variant': '#334E68',
              'outline': '#64748B',
              'outline-variant': '#E5E7EB',
              'error': '#991B1B',
              'on-error': '#FFFFFF',
              'error-container': '#FEE2E2',
              'on-error-container': '#7F1D1D',
              'success': '#1E3A5F',
              'on-success': '#FFFFFF',
              'success-container': '#E2E8F0',
              'on-success-container': '#0F172A',
              'warning': '#475569',
              'on-warning': '#FFFFFF',
              'warning-container': '#F3F4F6',
              'on-warning-container': '#0F172A',
            },
            borderRadius: {
              'sm': '6px',
              'DEFAULT': '8px',
              'md': '12px',
              'lg': '16px',
              'xl': '24px',
              'full': '9999px',
            },
            spacing: {
              'gutter-xs': '4px',
              'gutter-sm': '8px',
              'gutter-md': '16px',
              'gutter-lg': '24px',
              'gutter-xl': '32px',
              'section': '64px',
              'page-margin': '24px',
            },
            fontFamily: {
              'display': ['"Playfair Display"', 'sans-serif'],
              'headline': ['"Playfair Display"', 'sans-serif'],
              'title': ['"Plus Jakarta Sans"', 'sans-serif'],
              'body': ['"Plus Jakarta Sans"', 'sans-serif'],
              'label': ['"Plus Jakarta Sans"', 'sans-serif'],
            },
            fontSize: {
              'display-lg': ['52px', { lineHeight: '60px', letterSpacing: '-0.5px', fontWeight: '700' }],
              'display-lg-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '700' }],
              'headline-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.25px', fontWeight: '700' }],
              'headline-lg-mobile': ['26px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '700' }],
              'headline-md': ['28px', { lineHeight: '36px', letterSpacing: '-0.15px', fontWeight: '600' }],
              'headline-sm': ['22px', { lineHeight: '30px', letterSpacing: '0px', fontWeight: '600' }],
              'title-lg': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
              'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
              'body-lg': ['16px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '400' }],
              'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
              'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0.1px', fontWeight: '400' }],
              'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.1px', fontWeight: '600' }],
              'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
              'label-sm': ['12px', { lineHeight: '14px', letterSpacing: '0.3px', fontWeight: '600' }],
            },
            transitionDuration: {
              'state-change': '150ms',
              'surface-enter': '250ms',
              'surface-exit': '180ms',
            },
            transitionDelay: {
              'state-change': '0ms',
              'surface-enter': '0ms',
              'surface-exit': '0ms',
            },
            transitionTimingFunction: {
              'state-change': 'ease-out',
              'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
              'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
            },
          },
        },
      };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
      .material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
        display: inline-block;
        width: 1em;
        height: 1em;
        line-height: 1 !important;
        box-sizing: content-box;
        overflow: hidden;
        white-space: nowrap;
        direction: ltr;
        vertical-align: middle;
      }
      [hidden] { display: none !important; }
    </style>
</head>
  <body class="bg-pure-white text-on-surface font-body antialiased overflow-x-hidden">
    @include('components.navbar')
    
    <main>
      <!-- Top Utility Bar -->
<div class="hidden md:block bg-deep-navy text-pure-white border-b border-classic-navy">
  <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-2">
    <div class="flex items-center gap-3">
      <span class="text-soft-gray text-sm">Senin – Jumat: 07.30 – 21.00 WIB · Sabtu: 08.00 – 16.00 WIB</span>
      <span class="text-soft-gray text-sm ml-2">|</span>
      <a href="mailto:perpustakaan@cendekia.ac.id" class="text-soft-gray text-sm">perpustakaan@cendekia.ac.id</a>
    </div>
    <div class="flex items-center gap-2">
      <a href="#kontak" class="font-label text-label-sm text-soft-gray hover:text-pure-white transition-colors duration-150">Layanan Bantuan</a>
      <span class="text-muted-blue mx-1">|</span>
      <a href="#admin-portal" class="font-label text-label-sm text-pure-white hover:text-soft-gray transition-colors duration-150">Portal Admin</a>
    </div>
  </div>
</div>

<!-- Main Navigation Header -->
<header class="sticky top-0 z-40 bg-deep-navy text-pure-white border-b border-classic-navy shadow-sm">
  <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between gap-2">
    <a href="#koleksi" class="flex items-center gap-2 lg:gap-4 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white rounded">
      <div class="w-8 h-8 lg:w-10 rounded bg-classic-navy border border-muted-blue flex items-center justify-center text-pure-white shrink-0" aria-hidden="true">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
          <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"></path>
          <path d="M12 6v7"></path>
          <path d="M9 9.5h6"></path>
        </svg>
      </div>
      <div class="flex flex-col">
        <span class="font-headline text-title-md lg:text-title-lg text-pure-white leading-tight">Perpustakaan Cendekia</span>
        <span class="font-body text-body-sm text-soft-gray">Universitas Cendekia Nusantara</span>
      </div>
    </a>

    <!-- Desktop Navigation Links -->
    <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-3">
      <a href="#koleksi" class="font-label text-label-lg text-pure-white border-b-2 border-pure-white py-1">Beranda</a>
      <a href="#koleksi" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Katalog Buku</a>
      <a href="#program-studi" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Program Studi</a>
      <a href="#fasilitas" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Fasilitas</a>
      <a href="#berita" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Berita &amp; Pengumuman</a>
      <a href="#kontak" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Kontak</a>
    </nav>

    <!-- Header Actions -->
    <div class="flex items-center gap-2">
      <a href="#usulan-buku" class="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-classic-navy text-pure-white border border-muted-blue font-label text-label-sm hover:bg-muted-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white transition-colors duration-150 ease-state-change">
        <span>Usulan Buku</span>
      </a>
      <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-classic-navy border border-muted-blue text-pure-white hover:bg-muted-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white transition-colors duration-150">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">menu</span>
      </button>
    </div>
  </nav>

  <!-- Mobile Navigation Drawer -->
  <nav id="mobile-nav-drawer" aria-label="Navigasi Mobile" class="lg:hidden bg-deep-navy border-t border-classic-navy px-4 py-3">
    <div class="flex flex-col gap-2">
      <a href="#koleksi" class="px-3 py-2 rounded bg-classic-navy text-pure-white font-label text-label-sm">Beranda</a>
      <a href="#koleksi" class="px-3 py-2 rounded text-soft-gray hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Katalog Buku</a>
      <a href="#program-studi" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy:hover:text-pure-white font-label text-label-sm transition-colors duration-150">Program Studi</a>
      <a href="#fasilitas" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy:hover:text-pure-white font-label text-label-sm transition-colors duration-150">Fasilitas</a>
      <a href="#berita" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Berita &amp; Pengumuman</a>
      <a href="#kontak" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Kontak</a>
      <div class="pt-2 mt-2 border-t border-classic-navy flex flex-col gap-1">
        <a href="#usulan-buku" class="w-full inline-flex items-center justify-center px-4 py-2 rounded bg-pure-white text-deep-navy font-label text-label-sm">Usulan Buku</a>
        <a href="#admin-portal" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded border border-muted-blue text-pure-white font-label text-label-sm">
          <span class="material-symbols-outlined text-md" aria-hidden="true">admin_panel_settings</span>
          <span>Portal Admin</span>
        </a>
      </div>
    </div>
  </nav>
</header>

<!-- Book Detail -->
<section class="py-12">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid lg:grid-cols-2 gap-8">
      <!-- Book Cover -->
      <div class="relative">
        <div class="h-64 w-full bg-gradient-to-b from-classic-navy to-deep-navy flex items-center justify-center">
          <span class="text-3xl text-pure-white font-display">Cover Buku</span>
        </div>
        <img src="{{ asset('images/book-placeholder.svg') }}" alt="Cover Buku" class="absolute inset-0 w-full h-full object-cover">
      </div>
      
      <!-- Book Info -->
      <div>
        <h1 class="font-display text-4xl lg:text-5xl font-bold text-classic-navy mb-2">Judul Buku</h1>
        <p class="font-medium text-muted-blue mb-3">Oleh: Penulis</p>
        
        <div class="grid grid-cols-2 gap-4 mb-4">
          <div>
            <p class="text-soft-gray text-sm mb-1">Penerbit</p>
            <p class="text-classic-navy">PT Penerbit Andi</p>
          </div>
          <div>
            <p class="text-soft-gray text-sm mb-1">Tahun Terbit</p>
            <p class="text-classic-navy">2023</p>
          </div>
        </div>
        
        <div class="grid grid-cols-3 gap-4 mb-4">
          <div>
            <p class="text-soft-gray text-sm mb-1">ISBN</p>
            <p class="text-classic-navy">978-602-256-123-4</p>
          </div>
          <div>
            <p class="text-soft-gray text-sm mb-1">Kategori</p>
            <p class="text-classic-navy">Teknologi</p>
          </div>
          <div>
            <p class="text-soft-gray text-sm mb-1">Stok</p>
            <p class="text-green-600 font-bold">15</p>
          </div>
        </div>
        
        <p class="font-body text-muted-blue line-clamp-4 mb-4">
          Deskripsi buku ini menyajikan pemahaman komprehensif tentang topik yang relevan dengan bidang ilmu komputer dan pengembangan perangkat lunak modern.
        </p>
        
        <div class="mt-4">
          <span class="inline-flex items-center gap-1 px-3 py-1 rounded bg-green-100 text-green-800 text-xs font-medium">
            <span class="material-symbols-outlined text-xs">check_circle</span>
            Tersedia
          </span>
          <span class="inline-flex items-center gap-1 px-3 py-1 rounded bg-red-100 text-red-800 text-xs font-medium">
            <span class="material-symbols-outlined text-xs">close</span>
            Tidak Tersedia
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Books -->
<section class="py-12 bg-light-gray">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="font-display text-2xl lg:text-3xl font-bold text-classic-navy mb-4">Buku Terkait</h2>
    <div class="grid grid-cols-2 gap-4">
      <!-- Related book cards -->
      <div class="rounded-lg bg-white shadow-sm p-4 hover:shadow-md transition-shadow duration-200">
        <div class="h-32 w-full bg-muted-blue flex items-center justify-center text-soft-gray text-sm"></div>
        <h3 class="font-semibold text-classic-navy mt-2">Buku Terkait 1</h3>
        <p class="text-soft-gray text-xs">Penulis: Andi Wijaya</p>
      </div>
      <div class="rounded-lg bg-white shadow-sm p-4 hover:shadow-md transition-shadow duration-200">
        <div class="h-32 w-full bg-muted-blue flex items-center justify-center text-soft-gray text-sm"></div>
        <h3 class="font-semibold text-classic-navy mt-2">Buku Terkait 2</h3>
        <p class="text-soft-gray text-xs">Penulis: Siti Nurhaliza</p>
      </div>
    </div>
  </div>
</section>
</main>

<!-- Footer -->
@include('components.footer')
</body>
</html>