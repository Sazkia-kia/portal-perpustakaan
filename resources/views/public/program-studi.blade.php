
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Program Studi - Perpustakaan Cendekia</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'deep-navy': '#0F172A',
                        'classic-navy': '#1E3A5F',
                        'muted-blue': '#334E68',
                        'soft-gray': '#E5E7EB',
                        'light-gray': '#F3F4F6'
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <style>
        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0F172A;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .program-card {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, .09);
        }

        .program-search:focus {
            outline: none;
            border-color: #1E3A5F;
            box-shadow: 0 0 0 3px rgba(30, 58, 95, .12);
        }
    </style>
</head>

<body class="bg-light-gray antialiased">

@php
    $programRows = collect($programs ?? []);
@endphp

@include('components.navbar')

<main>

    <!-- Page Header -->
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6">

                <div>
                    <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                        Informasi Akademik
                    </span>

                    <h1 class="text-3xl md:text-4xl font-bold text-deep-navy mt-3">
                        Program Studi
                    </h1>

                    <p class="text-muted-blue mt-3 max-w-2xl leading-relaxed">
                        Temukan berbagai bidang keilmuan dan koleksi referensi
                        akademik yang tersedia untuk mendukung kegiatan
                        pembelajaran, penelitian, dan pengembangan ilmu pengetahuan.
                    </p>
                </div>

                <div class="bg-light-gray rounded-xl px-6 py-4 min-w-36">
                    <p class="text-3xl font-bold text-classic-navy">
                        {{ $programRows->count() }}
                    </p>
                    <p class="text-sm text-muted-blue mt-1">
                        Program Studi
                    </p>
                </div>

            </div>

            <!-- Search -->
            <div class="mt-8">
                <label for="programSearch" class="block text-sm font-semibold text-deep-navy mb-2">
                    Cari Program Studi
                </label>

                <div class="relative max-w-2xl">
                    <input
                        type="search"
                        id="programSearch"
                        placeholder="Cari nama, kode, atau deskripsi program studi..."
                        class="program-search w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-sm"
                    >

                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-muted-blue">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m16 16 4 4"/>
                        </svg>
                    </span>
                </div>
            </div>

        </div>
    </section>

    <!-- Program List -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between gap-4 mb-7">
                <div>
                    <h2 class="text-2xl font-bold text-deep-navy">
                        Daftar Program Studi
                    </h2>
                    <p class="text-sm text-muted-blue mt-1">
                        Jelajahi bidang keilmuan yang tersedia.
                    </p>
                </div>
            </div>

            @if($programRows->isNotEmpty())

                <div id="programGrid"
                     class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($programRows as $index => $program)

                        <article
                            class="program-card bg-white rounded-xl border border-gray-200 p-6 flex flex-col h-full"
                            data-name="{{ strtolower($program->name ?? '') }}"
                            data-code="{{ strtolower($program->code ?? '') }}"
                            data-description="{{ strtolower($program->description ?? '') }}"
                        >

                            <!-- Icon -->
                            <div class="flex items-start justify-between mb-5">

                                <div class="w-14 h-14 rounded-xl bg-gray-100 flex items-center justify-center text-classic-navy">

                                    <svg class="w-7 h-7" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="1.7"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         aria-hidden="true">

                                        @if($index % 4 === 0)
                                            <rect x="3" y="4" width="18" height="15" rx="2"/>
                                            <path d="M8 21h8M12 19v2M7 8h10M7 12h6"/>
                                        @elseif($index % 4 === 1)
                                            <path d="M4 19V5M4 19h17"/>
                                            <path d="m7 15 4-4 3 2 6-7"/>
                                        @elseif($index % 4 === 2)
                                            <path d="M12 3 3 8l9 5 9-5-9-5Z"/>
                                            <path d="M5 10v5c4 4 10 4 14 0v-5"/>
                                            <path d="M21 8v7"/>
                                        @else
                                            <path d="M12 3a8 8 0 0 0-5 14.25V21h10v-3.75A8 8 0 0 0 12 3Z"/>
                                            <path d="M9 21v-3M15 21v-3M9 11h.01M15 11h.01"/>
                                        @endif

                                    </svg>

                                </div>

                                <span class="text-xs font-bold tracking-wider text-classic-navy bg-gray-100 rounded-full px-3 py-2">
                                    {{ $program->code ?? 'PROGRAM' }}
                                </span>

                            </div>

                            <!-- Information -->
                            <div class="flex-1">

                                <h3 class="text-xl font-bold text-deep-navy leading-snug">
                                    {{ $program->name }}
                                </h3>

                                <div class="w-12 h-1 bg-classic-navy rounded-full my-4"></div>

                                <p class="text-sm text-muted-blue leading-relaxed">
                                    {{ $program->description ?: 'Informasi program studi belum tersedia.' }}
                                </p>

                            </div>

                            <!-- Footer -->
                            <div class="border-t border-gray-100 mt-6 pt-4 flex items-center justify-between">

                                <span class="text-xs text-gray-500">
                                    Perpustakaan Cendekia
                                </span>

                                <a
                                    href="{{ url('/books') }}"
                                    class="inline-flex items-center gap-2 text-sm font-semibold text-classic-navy hover:text-deep-navy transition"
                                >
                                    Lihat Koleksi

                                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round">
                                        <path d="M5 12h14"/>
                                        <path d="m13 6 6 6-6 6"/>
                                    </svg>
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

                <!-- Empty Search -->
                <div id="emptyProgram" class="hidden bg-white rounded-xl border border-gray-200 text-center py-16 mt-6">

                    <div class="text-4xl mb-4">🔎</div>

                    <h3 class="text-xl font-bold text-deep-navy">
                        Program Studi Tidak Ditemukan
                    </h3>

                    <p class="text-sm text-muted-blue mt-2">
                        Coba gunakan kata kunci pencarian lainnya.
                    </p>

                </div>

            @else

                <div class="bg-white rounded-xl border border-gray-200 text-center py-20 px-5">

                    <div class="text-5xl mb-5">🎓</div>

                    <h3 class="text-xl font-bold text-deep-navy">
                        Belum Ada Program Studi
                    </h3>

                    <p class="text-sm text-muted-blue mt-2">
                        Data program studi belum tersedia.
                    </p>

                </div>

            @endif

        </div>
    </section>

    <!-- Call to Action -->
    <section class="pb-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="bg-deep-navy rounded-2xl p-8 md:p-12 text-white flex flex-col md:flex-row md:items-center md:justify-between gap-6">

                <div>
                    <span class="text-xs uppercase tracking-[0.2em] text-gray-300 font-semibold">
                        Jelajahi Pengetahuan
                    </span>

                    <h2 class="text-2xl md:text-3xl font-bold mt-3">
                        Temukan Referensi Akademik Anda
                    </h2>

                    <p class="text-gray-300 text-sm mt-3 max-w-xl leading-relaxed">
                        Jelajahi koleksi buku dan referensi yang mendukung
                        kegiatan pembelajaran di setiap program studi.
                    </p>
                </div>

                <a
                    href="{{ url('/books') }}"
                    class="inline-flex items-center justify-center gap-2 bg-white text-deep-navy px-6 py-3 rounded-lg font-semibold text-sm hover:bg-gray-100 transition shrink-0"
                >
                    Jelajahi Katalog

                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m13 6 6 6-6 6"/>
                    </svg>
                </a>

            </div>

        </div>
    </section>

</main>

@include('components.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('programSearch');
    const cards = document.querySelectorAll('.program-card');
    const emptyMessage = document.getElementById('emptyProgram');

    searchInput?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.dataset.name || '';
            const code = card.dataset.code || '';
            const description = card.dataset.description || '';

            const matches =
                name.includes(keyword) ||
                code.includes(keyword) ||
                description.includes(keyword);

            card.classList.toggle('hidden', !matches);

            if (matches) visibleCount++;
        });

        if (emptyMessage) {
            emptyMessage.classList.toggle('hidden', visibleCount > 0);
        }
    });
});
</script>

</body>
</html>
