
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Berita Terbaru | Perpustakaan Cendekia</title>

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'deep-navy': '#0F172A',
                        'classic-navy': '#1E3A5F',
                        'muted-blue': '#334E68',
                        'soft-gray': '#E5E7EB',
                        'light-gray': '#F3F4F6',
                        'pure-white': '#FFFFFF'
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        headline: ['Playfair Display', 'serif'],
                        title: ['Plus Jakarta Sans', 'sans-serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                        label: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .news-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 35px rgba(15, 23, 42, .10);
        }

        .news-image {
            transition: transform .5s ease;
        }

        .news-card:hover .news-image {
            transform: scale(1.05);
        }

        .news-image-wrapper {
            height: 240px;
            overflow: hidden;
            background: #e5e7eb;
            position: relative;
        }

        .news-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-light-gray text-deep-navy font-body antialiased overflow-x-hidden">

    @include('components.navbar')

    @php
        $newsItems = \App\Models\News::query()
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Fungsi menentukan URL gambar berita
        |--------------------------------------------------------------------------
        | Mendukung:
        | 1. URL Supabase / URL eksternal
        | 2. public/images/nama-file.jpg
        | 3. images/nama-file.jpg
        | 4. storage/news/nama-file.jpg
        | 5. news/nama-file.jpg (Laravel public storage)
        */

        $getNewsImage = function ($path) {
            if (!$path) {
                return null;
            }

            $path = trim(str_replace('\\', '/', $path));

            // URL eksternal atau Supabase
            if (preg_match('/^https?:\/\//i', $path)) {
                return $path;
            }

            // Hapus awalan slash
            $path = ltrim($path, '/');

            // File di public/images
            if (str_starts_with($path, 'public/images/')) {
                $path = substr($path, 7);
                return asset($path);
            }

            if (str_starts_with($path, 'images/')) {
                return asset($path);
            }

            // File yang sudah memiliki awalan storage/
            if (str_starts_with($path, 'storage/')) {
                return asset($path);
            }

            // File dengan awalan public/
            if (str_starts_with($path, 'public/')) {
                $path = substr($path, 7);
            }

            // File yang tersimpan pada Laravel public disk
            return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
        };
    @endphp

    <main>

        <!-- HERO -->
        <section class="bg-deep-navy text-white py-16 md:py-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl">

                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-8 h-px bg-white"></span>

                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-gray-300">
                            Informasi dan Kabar Terbaru
                        </span>
                    </div>

                    <h1 class="font-display text-4xl md:text-6xl font-bold leading-tight">
                        Berita Perpustakaan
                    </h1>

                    <p class="mt-6 text-gray-300 text-sm md:text-lg leading-relaxed max-w-2xl">
                        Ikuti berbagai informasi, kegiatan, program, dan perkembangan
                        terbaru Perpustakaan Cendekia Universitas Cendekia Nusantara.
                    </p>

                    <a href="#daftar-berita"
                       class="inline-flex items-center gap-2 mt-8 px-6 py-3 bg-white text-deep-navy rounded-lg font-bold text-sm hover:bg-gray-200 transition">

                        Jelajahi Berita

                        <span class="material-symbols-outlined text-lg">
                            arrow_downward
                        </span>

                    </a>

                </div>

            </div>

        </section>

        <!-- DAFTAR BERITA -->
        <section id="daftar-berita" class="py-14 md:py-20 bg-light-gray">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- HEADING -->
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-10">

                    <div>

                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                            Informasi Terkini
                        </span>

                        <h2 class="font-display text-3xl md:text-4xl font-bold text-deep-navy mt-3">
                            Berita Terbaru
                        </h2>

                        <p class="text-muted-blue text-sm md:text-base mt-3 max-w-2xl leading-relaxed">
                            Temukan informasi dan aktivitas terbaru dari lingkungan perpustakaan.
                        </p>

                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl px-5 py-3 shadow-sm inline-flex items-center gap-3">

                        <span class="text-3xl font-bold text-classic-navy">
                            {{ $newsItems->count() }}
                        </span>

                        <span class="text-sm text-muted-blue">
                            Berita Tersedia
                        </span>

                    </div>

                </div>

                @if($newsItems->isNotEmpty())

                    <!-- GRID BERITA -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        @foreach($newsItems as $newsItem)

                            @php
                                $imageUrl = $getNewsImage($newsItem->image);

                                $excerpt = $newsItem->excerpt
                                    ?: \Illuminate\Support\Str::limit(
                                        strip_tags($newsItem->content ?? ''),
                                        130
                                    );

                                $publishedDate = $newsItem->created_at;
                            @endphp

                            <article class="news-card bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm flex flex-col">

                                <!-- FOTO BERITA DARI ADMIN -->
                                <div class="news-image-wrapper">

                                    @if($imageUrl)

                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $newsItem->title }}"
                                            class="news-image"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.style.display='none';this.nextElementSibling.classList.remove('hidden');"
                                        >

                                    @endif

                                    <!-- PLACEHOLDER -->
                                    <div class="{{ $imageUrl ? 'hidden' : '' }} absolute inset-0 bg-gradient-to-br from-classic-navy to-deep-navy flex flex-col items-center justify-center text-white">

                                        <span class="material-symbols-outlined text-5xl mb-2">
                                            newspaper
                                        </span>

                                        <span class="text-xs text-gray-300">
                                            Foto belum tersedia
                                        </span>

                                    </div>

                                </div>

                                <!-- KONTEN BERITA -->
                                <div class="p-5 flex flex-col flex-1">

                                    <!-- TANGGAL -->
                                    <div class="flex items-center gap-2 text-xs text-muted-blue mb-3">

                                        <span class="material-symbols-outlined text-base">
                                            calendar_month
                                        </span>

                                        <span>
                                            {{ $publishedDate ? $publishedDate->translatedFormat('d F Y') : 'Tanggal tidak tersedia' }}
                                        </span>

                                    </div>

                                    <!-- JUDUL -->
                                    <h3 class="font-display text-xl font-bold text-deep-navy leading-snug mb-3">
                                        {{ $newsItem->title }}
                                    </h3>

                                    <!-- DESKRIPSI -->
                                    <p class="text-sm text-muted-blue leading-relaxed flex-1">
                                        {{ $excerpt }}
                                    </p>

                                    <!-- FOOTER CARD -->
                                    <div class="border-t border-gray-100 mt-5 pt-4 flex items-center justify-between">

                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-classic-navy">

                                            <span class="w-2 h-2 bg-green-600 rounded-full"></span>

                                            Informasi Perpustakaan

                                        </span>

                                        <span class="material-symbols-outlined text-classic-navy text-lg">
                                            article
                                        </span>

                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <!-- KOSONG -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">

                        <span class="material-symbols-outlined text-6xl text-gray-300">
                            newspaper
                        </span>

                        <h3 class="font-display text-2xl font-bold text-deep-navy mt-5">
                            Belum Ada Berita
                        </h3>

                        <p class="text-sm text-muted-blue mt-3">
                            Berita terbaru perpustakaan akan ditampilkan di halaman ini.
                        </p>

                    </div>

                @endif

            </div>

        </section>

        <!-- CTA -->
        <section class="bg-white py-14">

            <div class="max-w-5xl mx-auto px-4 text-center">

                <span class="material-symbols-outlined text-4xl text-classic-navy">
                    menu_book
                </span>

                <h2 class="font-display text-2xl md:text-3xl font-bold text-deep-navy mt-4">
                    Tetap Terhubung dengan Cendekia
                </h2>

                <p class="text-muted-blue text-sm md:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    Dapatkan informasi terbaru mengenai kegiatan, layanan,
                    dan perkembangan Perpustakaan Cendekia.
                </p>

                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 mt-7 px-7 py-3 bg-classic-navy text-white rounded-lg font-semibold text-sm hover:bg-deep-navy transition">

                    Kembali ke Beranda

                    <span class="material-symbols-outlined text-lg">
                        arrow_forward
                    </span>

                </a>

            </div>

        </section>

    </main>

    @include('components.footer')

</body>
</html>
