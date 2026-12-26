<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fasilitas Perpustakaan | Cendekia</title>

    <script src="https://cdn.tailwindcss.com"></script>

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
                        body: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: 'Playfair Display', serif;
        }

        [x-cloak] {
            display: none !important;
        }

        .facility-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .facility-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 35px rgba(15, 23, 42, .10);
        }

        .facility-image {
            transition: transform .5s ease;
        }

        .facility-card:hover .facility-image {
            transform: scale(1.06);
        }
    </style>
</head>

<body class="bg-light-gray text-deep-navy font-body antialiased overflow-x-hidden">

    <!-- Navbar -->
    @include('components.navbar')

    @php
        $facilities = \App\Models\Facility::query()->orderBy('name')->get();
    @endphp

    <main>

        <!-- Hero Section -->
        <section class="bg-deep-navy text-white py-16 md:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl">
                    <span
                        class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.2em] uppercase text-gray-300 mb-5">
                        <span class="w-8 h-px bg-white"></span>
                        Sarana dan Prasarana
                    </span>

                    <h1 class="font-display text-4xl md:text-6xl font-bold leading-tight">
                        Fasilitas Perpustakaan
                    </h1>

                    <p class="mt-6 text-gray-300 text-sm md:text-lg leading-relaxed max-w-2xl">
                        Temukan berbagai fasilitas modern yang dirancang
                        untuk mendukung kegiatan membaca, belajar,
                        penelitian, dan kolaborasi akademik.
                    </p>

                    <div class="flex flex-wrap gap-3 mt-8">
                        <a href="#daftar-fasilitas"
                            class="inline-flex items-center gap-2 bg-white text-deep-navy px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-200 transition">
                            Jelajahi Fasilitas
                            <span aria-hidden="true">↓</span>
                        </a>

                        <a href="{{ route('home') }}"
                            class="inline-flex items-center px-6 py-3 rounded-lg border border-gray-500 text-white text-sm font-semibold hover:bg-white/10 transition">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <!-- Facility Section -->
        <section id="daftar-fasilitas" class="py-14 md:py-20 bg-light-gray">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">


                <!-- Heading Fasilitas -->
                <div class="text-center mb-10">
                    <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                        Sarana dan Prasarana
                    </span>

                    <h2 class="font-display text-3xl md:text-4xl font-bold text-deep-navy mt-3">
                        Fasilitas Unggulan Kami
                    </h2>

                    <p class="text-muted-blue text-sm md:text-base mt-3 max-w-2xl mx-auto leading-relaxed">
                        Nikmati berbagai fasilitas yang disediakan untuk menunjang
                        kenyamanan membaca, belajar, dan kegiatan penelitian.
                    </p>

                    <div class="flex justify-center mt-6">
                        <div
                            class="inline-flex items-center gap-3 bg-white border border-gray-200 rounded-xl px-6 py-3 shadow-sm">
                            <span class="text-3xl font-bold text-classic-navy">
                                {{ $facilities->count() }}
                            </span>
                            <span class="text-sm text-muted-blue">
                                Fasilitas Tersedia
                            </span>
                        </div>
                    </div>
                </div>


                @if ($facilities->isNotEmpty())

                    <!-- Facility Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        @foreach ($facilities as $facility)
                            @php
                                $facilityImages = [
                                    'cafe buku' => 'library-interior.jpg',
                                    'koleksi digital' => 'facility-digital-library.jpg',
                                    'komputer lab' => 'facility-computer-lab.jpg',
                                    'ruang baca' => 'facility-reading-room.jpg',
                                ];

                                $facilityName = strtolower(trim($facility->name));

                                $imageFile = $facilityImages[$facilityName] ?? $facility->image;

                                if ($imageFile && str_starts_with($imageFile, 'http')) {
                                    $imageUrl = $imageFile;
                                } elseif ($imageFile && isset($facilityImages[$facilityName])) {
                                    $imageUrl = asset('images/' . $imageFile);
                                } elseif ($imageFile) {
                                    $imageUrl = asset(
                                        str_starts_with($imageFile, 'images/') ||
                                        str_starts_with($imageFile, 'storage/')
                                            ? $imageFile
                                            : 'images/' . $imageFile,
                                    );
                                } else {
                                    $imageUrl = asset('images/library-interior.jpg');
                                }
                            @endphp

                            <article
                                class="facility-card bg-white rounded-xl overflow-hidden border border-gray-200 shadow-sm">

                                <!-- Image -->

                                <div class="relative h-56 bg-gray-100 overflow-hidden">
                                    <img src="{{ $imageUrl }}" alt="{{ $facility->name }}"
                                        class="facility-image w-full h-full object-cover" loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/library-interior.jpg') }}';">
                                </div>


                                <!-- Content -->
                                <div class="p-5">

                                    <div class="flex items-center gap-2 mb-3">
                                        <span class="w-2 h-2 rounded-full bg-green-600"></span>
                                        <span class="text-xs font-semibold text-muted-blue uppercase tracking-wider">
                                            Fasilitas Perpustakaan
                                        </span>
                                    </div>

                                    <h3 class="font-display text-xl font-bold text-deep-navy mb-3">
                                        {{ $facility->name }}
                                    </h3>

                                    <p class="text-sm text-muted-blue leading-relaxed">
                                        {{ $facility->description ?: 'Informasi fasilitas belum tersedia.' }}
                                    </p>

                                    <div class="border-t border-gray-100 mt-5 pt-4">
                                        <span class="text-xs font-semibold text-classic-navy">
                                            Universitas Cendekia Nusantara
                                        </span>
                                    </div>

                                </div>

                            </article>
                        @endforeach

                    </div>
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center">

                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-5" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5">
                            <rect x="3" y="3" width="18" height="18" rx="2" />
                            <path d="M8 10h8M8 14h8" />
                        </svg>

                        <h3 class="font-display text-2xl font-bold text-deep-navy">
                            Belum Ada Data Fasilitas
                        </h3>

                        <p class="text-sm text-muted-blue mt-3">
                            Data fasilitas perpustakaan belum ditambahkan.
                        </p>

                    </div>

                @endif

            </div>
        </section>

        <!-- Call to Action -->
        <section class="bg-white py-14">
            <div class="max-w-5xl mx-auto px-4 text-center">

                <h2 class="font-display text-2xl md:text-3xl font-bold text-deep-navy">
                    Kunjungi Perpustakaan Cendekia
                </h2>

                <p class="text-muted-blue text-sm md:text-base mt-4 max-w-2xl mx-auto leading-relaxed">
                    Manfaatkan fasilitas yang tersedia untuk mendukung
                    perjalanan akademik dan pengembangan ilmu pengetahuan.
                </p>

                <a href="{{ route('home') }}"
                    class="inline-flex items-center justify-center mt-7 px-7 py-3 bg-classic-navy text-white rounded-lg font-semibold text-sm hover:bg-deep-navy transition">
                    Kembali ke Beranda
                </a>

            </div>
        </section>

    </main>

    <!-- Footer -->
    @include('components.footer')

</body>

</html>
