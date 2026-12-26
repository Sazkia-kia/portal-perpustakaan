
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kontak | Perpustakaan Cendekia</title>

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

        .contact-card {
            transition: transform .3s ease, box-shadow .3s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(15, 23, 42, .09);
        }
    </style>
</head>

<body class="bg-light-gray text-deep-navy antialiased">

    @include('components.navbar')

    @php
        $profile = \App\Models\InstitutionProfile::first();
    @endphp

    <main>

        <!-- HERO -->
        <section class="bg-deep-navy text-white py-16 md:py-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <span class="text-xs font-bold tracking-[0.2em] uppercase text-gray-300">
                    Informasi dan Layanan
                </span>

                <h1 class="font-display text-4xl md:text-6xl font-bold mt-4">
                    Hubungi Kami
                </h1>

                <p class="text-gray-300 text-sm md:text-lg leading-relaxed max-w-2xl mt-5">
                    Kami siap membantu kebutuhan informasi, layanan,
                    dan referensi akademik Anda di Perpustakaan Cendekia.
                </p>

            </div>

        </section>

        <!-- CONTACT -->
        <section id="kontak" class="py-14 md:py-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <!-- HEADING -->
                <div class="text-center mb-12">

                    <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                        Informasi Perpustakaan
                    </span>

                    <h2 class="font-display text-3xl md:text-4xl font-bold text-deep-navy mt-3">
                        Informasi Kontak
                    </h2>

                    <p class="text-muted-blue text-sm md:text-base max-w-2xl mx-auto mt-4 leading-relaxed">
                        Silakan hubungi kami melalui informasi berikut
                        untuk mendapatkan bantuan dan informasi lebih lanjut.
                    </p>

                </div>

                <!-- CONTACT CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- ADDRESS -->
                    <div class="contact-card bg-white border border-gray-200 rounded-2xl p-7 shadow-sm">

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-classic-navy flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-2xl">location_on</span>
                        </div>

                        <h3 class="font-display text-2xl font-bold text-deep-navy mb-4">
                            Alamat
                        </h3>

                        <p class="text-sm text-muted-blue leading-relaxed">
                            {{ $profile->address ?? 'Alamat perpustakaan belum tersedia.' }}
                        </p>

                    </div>

                    <!-- CONTACT INFO -->
                    <div class="contact-card bg-white border border-gray-200 rounded-2xl p-7 shadow-sm">

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-classic-navy flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-2xl">contact_mail</span>
                        </div>

                        <h3 class="font-display text-2xl font-bold text-deep-navy mb-4">
                            Kontak
                        </h3>

                        <div class="space-y-4 text-sm">

                            <div>
                                <p class="font-semibold text-deep-navy mb-1">Telepon</p>

                                @if($profile?->phone)
                                    <a href="tel:{{ $profile->phone }}" class="text-muted-blue hover:text-classic-navy transition">
                                        {{ $profile->phone }}
                                    </a>
                                @else
                                    <p class="text-muted-blue">Belum tersedia</p>
                                @endif
                            </div>

                            <div>
                                <p class="font-semibold text-deep-navy mb-1">Email</p>

                                @if($profile?->email)
                                    <a href="mailto:{{ $profile->email }}" class="text-muted-blue hover:text-classic-navy transition break-all">
                                        {{ $profile->email }}
                                    </a>
                                @else
                                    <p class="text-muted-blue">Belum tersedia</p>
                                @endif
                            </div>

                            <div>
                                <p class="font-semibold text-deep-navy mb-1">Website</p>

                                @if($profile?->website)
                                    <a href="{{ str_starts_with($profile->website, 'http') ? $profile->website : 'https://' . $profile->website }}"
                                        target="_blank" rel="noopener noreferrer"
                                        class="text-muted-blue hover:text-classic-navy transition break-all">
                                        {{ $profile->website }}
                                    </a>
                                @else
                                    <p class="text-muted-blue">Belum tersedia</p>
                                @endif
                            </div>

                        </div>

                    </div>

                    <!-- OPERATIONAL HOURS -->
                    <div class="contact-card bg-white border border-gray-200 rounded-2xl p-7 shadow-sm">

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-classic-navy flex items-center justify-center mb-5">
                            <span class="material-symbols-outlined text-2xl">schedule</span>
                        </div>

                        <h3 class="font-display text-2xl font-bold text-deep-navy mb-4">
                            Jam Operasional
                        </h3>

                        <div class="space-y-4 text-sm text-muted-blue">

                            <div>
                                <p class="font-semibold text-deep-navy">Senin – Jumat</p>
                                <p>07.30 – 21.00 WIB</p>
                            </div>

                            <div>
                                <p class="font-semibold text-deep-navy">Sabtu</p>
                                <p>08.00 – 16.00 WIB</p>
                            </div>

                            <div>
                                <p class="font-semibold text-deep-navy">Minggu & Hari Libur</p>
                                <p class="text-red-600 font-semibold">Tutup</p>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- MAP -->
                <div class="mt-10 bg-white border border-gray-200 rounded-2xl p-6 md:p-8 shadow-sm">

                    <div class="flex items-center gap-3 mb-6">

                        <div class="w-11 h-11 rounded-xl bg-blue-50 text-classic-navy flex items-center justify-center">
                            <span class="material-symbols-outlined text-2xl">map</span>
                        </div>

                        <div>
                            <h2 class="font-display text-xl md:text-2xl font-bold text-deep-navy">
                                Lokasi Perpustakaan
                            </h2>

                            <p class="text-sm text-muted-blue mt-1">
                                Temukan lokasi perpustakaan kami.
                            </p>
                        </div>

                    </div>

                    @if($profile?->address)

                        <iframe
                            title="Peta lokasi perpustakaan"
                            src="https://www.google.com/maps?q={{ urlencode($profile->address) }}&output=embed"
                            width="100%"
                            height="350"
                            style="border:0"
                            class="rounded-xl"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen>
                        </iframe>

                    @else

                        <div class="h-64 bg-gray-100 rounded-xl flex flex-col items-center justify-center text-center p-6">
                            <span class="material-symbols-outlined text-5xl text-classic-navy">
                                location_on
                            </span>

                            <p class="font-semibold text-deep-navy mt-3">
                                Lokasi Belum Tersedia
                            </p>

                            <p class="text-sm text-muted-blue mt-2">
                                Silakan lengkapi alamat perpustakaan melalui admin.
                            </p>
                        </div>

                    @endif

                </div>

            </div>

        </section>

    </main>

    @include('components.footer')

</body>
</html>
