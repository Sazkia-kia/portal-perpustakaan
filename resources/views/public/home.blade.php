@php
    use App\Models\Book;
    use App\Models\News;
    use App\Models\Announcement;
    use App\Models\Facility;
    use App\Models\DirectorMessage;
    use App\Models\VisionMission;
    use App\Models\StudyProgram;
    use App\Models\InstitutionProfile;

    $booksData = isset($books) ? $books : Book::latest()->take(4)->get();
    $newsData = isset($news) ? $news : News::latest()->take(3)->get();
    $announcementsData = isset($announcements)
        ? $announcements
        : Announcement::where('is_active', true)->latest()->take(3)->get();
    $facilitiesData = isset($facilities) ? $facilities : Facility::all();
    $programsData = isset($studyPrograms) ? $studyPrograms : StudyProgram::all();
    $director = isset($directorMessage) ? $directorMessage : DirectorMessage::first();
    $institution = isset($institutionProfile) ? $institutionProfile : InstitutionProfile::first();
    $visionMissionData = isset($visionMission) ? $visionMission : VisionMission::first();

    $totalBooks = Book::count();
    $availableBooks = Book::where('stock', '>', 0)->count();

    $imageUrl = function ($path, $fallback = null) {
        if (!$path) {
            return $fallback ? asset($fallback) : asset('images/library-bookshelves.jpg');
        }

        $path = str_replace('\\', '/', trim($path));

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, 7);
        }

        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        // Cek file di folder public
        if (file_exists(public_path($path))) {
            return asset($path);
        }

        // Cek file di storage/app/public
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        // Cek kemungkinan gambar tersimpan langsung di public/images
        $filename = basename($path);

        if (file_exists(public_path('images/' . $filename))) {
            return asset('images/' . $filename);
        }

        return $fallback ? asset($fallback) : asset('images/library-bookshelves.jpg');
    };

    $heroImage = asset('images/library-hero.jpg');
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Beranda | Portal Perpustakaan Cendekia</title>

    <meta name="description"
        content="Portal Perpustakaan Cendekia - Jelajahi koleksi buku, berita, fasilitas, dan layanan perpustakaan.">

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
                        body: ['Plus Jakarta Sans', 'sans-serif'],
                        title: ['Plus Jakarta Sans', 'sans-serif']
                    }
                }
            }
        };
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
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

        .hero-section {
            background-image:
                linear-gradient(90deg, rgba(15, 23, 42, .94), rgba(15, 23, 42, .65)),
                url('{{ $heroImage }}');
            background-size: cover;
            background-position: center;
        }

        .section-label {
            color: #334E68;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .book-card img,
        .facility-card img {
            transition: transform .4s ease;
        }

        .book-card:hover img,
        .facility-card:hover img {
            transform: scale(1.05);
        }

        .smooth-link {
            transition: all .2s ease;
        }

        section[id] {
            scroll-margin-top: 90px;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="bg-white text-deep-navy antialiased overflow-x-hidden">

    @include('components.navbar')

    <main>

        <!-- HERO -->
        <section id="beranda" class="hero-section relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-24 lg:py-32">
                <div class="max-w-3xl">

                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold tracking-wider mb-7">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        PORTAL PERPUSTAKAAN CENDEKIA
                    </span>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl leading-tight font-bold text-white mb-6">
                        Jelajahi Ilmu,<br>
                        <span class="text-slate-300">Temukan Inspirasi.</span>
                    </h1>

                    <p class="text-slate-200 text-base sm:text-lg leading-8 max-w-2xl mb-9">
                        Temukan berbagai koleksi buku, sumber referensi akademik,
                        jurnal, dan fasilitas pembelajaran untuk mendukung perjalanan
                        ilmu pengetahuan Anda.
                    </p>

                    <form action="{{ url('/books') }}" method="GET"
                        class="bg-white rounded-xl p-2 flex flex-col sm:flex-row gap-2 max-w-2xl shadow-xl">

                        <div class="flex items-center flex-1 px-3">
                            <span class="material-symbols-outlined text-muted-blue mr-3">search</span>

                            <input type="search" name="search" placeholder="Cari judul buku, penulis, atau ISBN..."
                                class="w-full border-0 focus:ring-0 text-sm text-deep-navy placeholder:text-slate-400">
                        </div>

                        <button type="submit"
                            class="bg-classic-navy hover:bg-deep-navy text-white px-7 py-3 rounded-lg font-semibold transition">
                            Cari Koleksi
                        </button>
                    </form>

                    <div class="flex flex-wrap gap-4 mt-8">
                        <a href="#koleksi"
                            class="inline-flex items-center gap-2 bg-white text-deep-navy hover:bg-slate-200 px-6 py-3 rounded-lg font-semibold transition">
                            <span class="material-symbols-outlined">menu_book</span>
                            Jelajahi Katalog
                        </a>

                        <a href="#usulan-buku"
                            class="inline-flex items-center gap-2 border border-white/60 text-white hover:bg-white/10 px-6 py-3 rounded-lg font-semibold transition">
                            Usulan Buku
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- STATISTIK -->
        <section class="bg-white border-b border-soft-gray">
            <div class="max-w-7xl mx-auto px-5 sm:px-8 py-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                    @foreach ([['auto_stories', $totalBooks, 'Total Koleksi Buku'], ['check_circle', $availableBooks, 'Buku Tersedia'], ['newspaper', $newsData->count(), 'Berita Perpustakaan'], ['domain', $facilitiesData->count(), 'Fasilitas']] as $stat)
                        <div class="flex items-center gap-4 p-5 rounded-xl bg-light-gray border border-soft-gray">
                            <div
                                class="w-12 h-12 shrink-0 rounded-lg bg-slate-200 text-classic-navy flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl">{{ $stat[0] }}</span>
                            </div>

                            <div>
                                <p class="text-2xl font-bold text-deep-navy">{{ number_format($stat[1]) }}</p>
                                <p class="text-xs sm:text-sm text-muted-blue">{{ $stat[2] }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>

        <!-- SAMBUTAN KEPALA PERPUSTAKAAN -->
        @if ($director)
            <section id="sambutan" class="py-16 lg:py-20">
                <div class="max-w-7xl mx-auto px-5 sm:px-8">

                    <div
                        class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center bg-white border border-soft-gray rounded-2xl p-6 sm:p-10 shadow-sm">

                        <div class="lg:col-span-4">
                            <div class="aspect-[4/5] max-w-sm mx-auto overflow-hidden rounded-xl bg-light-gray">
                                <img src="{{ $imageUrl($director->image, 'images/director-portrait.jpg') }}"
                                    alt="Kepala Perpustakaan" class="w-full h-full object-cover"
                                    onerror="this.onerror=null;this.src='{{ asset('images/director-portrait.jpg') }}';">
                            </div>
                        </div>

                        <div class="lg:col-span-8">
                            <p class="section-label mb-4">Sambutan Kepala Perpustakaan</p>

                            <h2 class="text-3xl lg:text-4xl leading-tight font-bold mb-6">
                                {{ $director->title }}
                            </h2>

                            <p class="text-muted-blue leading-8 text-sm sm:text-base">
                                {{ $director->message }}
                            </p>

                            <div class="mt-7 pt-6 border-t border-soft-gray">
                                <p class="font-bold text-lg">Kepala Perpustakaan</p>
                                <p class="text-sm text-muted-blue">
                                    {{ $institution->name ?? 'Perpustakaan Cendekia' }}
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        @endif

        <!-- KOLEKSI BUKU -->
        <section id="koleksi" class="bg-light-gray border-y border-soft-gray py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-5 mb-10">
                    <div>
                        <p class="section-label mb-3">Temukan Referensi</p>
                        <h2 class="text-3xl lg:text-4xl font-bold mb-3">Koleksi Buku Unggulan</h2>
                        <p class="text-muted-blue text-sm sm:text-base">
                            Jelajahi berbagai koleksi buku pilihan dari perpustakaan kami.
                        </p>
                    </div>

                    <a href="{{ url('/books') }}"
                        class="inline-flex items-center gap-2 text-classic-navy font-bold hover:gap-3 transition-all">
                        Lihat Semua Katalog
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </a>
                </div>

                @if ($booksData->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        @foreach ($booksData as $book)
                            <article
                                class="book-card bg-white border border-soft-gray rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition">

                                <a href="{{ url('/books') }}" class="block">
                                    <div class="aspect-[3/4] bg-slate-200 overflow-hidden">
                                        <img src="{{ $imageUrl($book->cover_image, 'images/featured-book-1.jpg') }}"
                                            alt="Sampul {{ $book->title }}" class="w-full h-full object-cover"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('images/featured-book-1.jpg') }}';">
                                    </div>
                                </a>

                                <div class="p-5">
                                    <span class="text-xs font-bold text-classic-navy uppercase tracking-wider">
                                        {{ $book->category ?? 'Koleksi Buku' }}
                                    </span>

                                    <h3 class="font-bold text-lg leading-snug mt-2 mb-2">
                                        {{ $book->title }}
                                    </h3>

                                    <p class="text-sm text-muted-blue mb-4">
                                        {{ $book->author }}
                                    </p>

                                    <div class="pt-4 border-t border-soft-gray flex items-center justify-between gap-2">
                                        <span
                                            class="text-xs font-semibold {{ $book->stock > 0 ? 'text-green-700' : 'text-red-600' }}">
                                            {{ $book->stock > 0 ? 'Tersedia' : 'Tidak tersedia' }}
                                        </span>

                                        <span class="text-xs text-muted-blue">
                                            Stok: {{ $book->stock }}
                                        </span>
                                    </div>
                                </div>

                            </article>
                        @endforeach

                    </div>
                @else
                    <div class="bg-white border border-soft-gray rounded-xl p-10 text-center">
                        <span class="material-symbols-outlined text-5xl text-slate-400">menu_book</span>
                        <p class="mt-3 font-semibold">Belum ada koleksi buku.</p>
                        <p class="text-sm text-muted-blue mt-1">Koleksi akan ditampilkan setelah ditambahkan oleh admin.
                        </p>
                    </div>
                @endif

            </div>
        </section>

        <!-- PROGRAM STUDI -->
        <section id="program-studi" class="py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="mb-10">
                    <p class="section-label mb-3">Koleksi Akademik</p>
                    <h2 class="text-3xl lg:text-4xl font-bold mb-3">Koleksi Berdasarkan Program Studi</h2>
                    <p class="text-muted-blue text-sm sm:text-base max-w-2xl">
                        Temukan referensi yang mendukung kegiatan belajar dan penelitian berdasarkan program studi.
                    </p>
                </div>

                @if ($programsData->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                        @foreach ($programsData as $program)
                            <a href="{{ url('/books') }}"
                                class="group flex items-start gap-4 p-6 bg-white border border-soft-gray rounded-xl hover:border-classic-navy hover:shadow-md transition">

                                <div
                                    class="w-12 h-12 shrink-0 rounded-lg bg-slate-100 text-classic-navy flex items-center justify-center">
                                    <span class="material-symbols-outlined text-2xl">school</span>
                                </div>

                                <div>
                                    <h3 class="font-bold text-lg group-hover:text-classic-navy transition">
                                        {{ $program->name }}
                                    </h3>

                                    <p class="text-sm text-muted-blue mt-2 leading-6">
                                        {{ $program->description }}
                                    </p>

                                    <span class="text-xs font-bold text-classic-navy mt-3 inline-block">
                                        {{ $program->code }}
                                    </span>
                                </div>
                            </a>
                        @endforeach

                    </div>
                @endif

            </div>
        </section>

        <!-- FASILITAS -->
        <section id="fasilitas" class="bg-light-gray border-y border-soft-gray py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="mb-10">
                    <p class="section-label mb-3">Sarana dan Prasarana</p>
                    <h2 class="text-3xl lg:text-4xl font-bold mb-3">Fasilitas Perpustakaan</h2>
                    <p class="text-muted-blue text-sm sm:text-base">
                        Ruang dan fasilitas untuk mendukung kegiatan belajar yang nyaman dan produktif.
                    </p>
                </div>

                @if ($facilitiesData->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                        @foreach ($facilitiesData as $facility)
                            <article
                                class="facility-card bg-white border border-soft-gray rounded-xl overflow-hidden shadow-sm hover:shadow-lg transition">

                                <div class="h-48 overflow-hidden bg-slate-200">
                                    <img src="{{ $imageUrl($facility->image, 'images/facility-reading-room.jpg') }}"
                                        alt="{{ $facility->name }}" class="w-full h-full object-cover"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/facility-reading-room.jpg') }}';">
                                </div>

                                <div class="p-5">
                                    <h3 class="font-bold text-lg mb-2">{{ $facility->name }}</h3>
                                    <p class="text-sm text-muted-blue leading-6">
                                        {{ $facility->description }}
                                    </p>
                                </div>

                            </article>
                        @endforeach

                    </div>
                @else
                    <p class="text-center text-muted-blue">Belum ada data fasilitas.</p>
                @endif

            </div>
        </section>

        <!-- VISI MISI -->
        @if ($visionMissionData)
            <section id="visi-misi" class="py-16 lg:py-20">
                <div class="max-w-7xl mx-auto px-5 sm:px-8">

                    <div class="text-center mb-10">
                        <p class="section-label mb-3">Tentang Kami</p>
                        <h2 class="text-3xl lg:text-4xl font-bold">Visi dan Misi Perpustakaan</h2>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="p-8 rounded-2xl bg-classic-navy text-white">
                            <span class="material-symbols-outlined text-4xl mb-5">visibility</span>
                            <h3 class="text-2xl font-bold mb-4">Visi</h3>
                            <p class="text-slate-200 leading-8 text-sm sm:text-base">
                                {{ $visionMissionData->vision }}
                            </p>
                        </div>

                        <div class="p-8 rounded-2xl bg-light-gray border border-soft-gray">
                            <span class="material-symbols-outlined text-4xl text-classic-navy mb-5">flag</span>
                            <h3 class="text-2xl font-bold mb-4">Misi</h3>
                            <p class="text-muted-blue leading-8 text-sm sm:text-base whitespace-pre-line">
                                {{ $visionMissionData->mission }}
                            </p>
                        </div>
                    </div>

                </div>
            </section>
        @endif

        <!-- BERITA DAN PENGUMUMAN -->
        <section id="berita" class="bg-light-gray border-y border-soft-gray py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

                    <!-- BERITA -->
                    <div class="lg:col-span-7">
                        <div class="flex items-center justify-between gap-4 mb-8">
                            <div>
                                <p class="section-label mb-2">Informasi Terkini</p>
                                <h2 class="text-3xl font-bold">Berita Terbaru</h2>
                            </div>

                            <a href="{{ url('/news') }}"
                                class="text-sm font-bold text-classic-navy hover:underline">
                                Semua Berita
                            </a>
                        </div>

                        <div class="space-y-4">
                            @forelse($newsData as $item)
                                <article
                                    class="bg-white border border-soft-gray rounded-xl p-6 hover:shadow-md transition">

                                    <div class="flex flex-col sm:flex-row gap-5">

                                        @if ($item->image)
                                            <div
                                                class="w-full sm:w-36 h-36 shrink-0 rounded-lg overflow-hidden bg-slate-100">
                                                <img src="{{ $imageUrl($item->image) }}" alt="{{ $item->title }}"
                                                    class="w-full h-full object-cover" loading="lazy">
                                            </div>
                                        @endif

                                        <div class="flex-1">
                                            <span class="text-xs text-muted-blue">
                                                {{ $item->created_at?->format('d F Y') }}
                                            </span>

                                            <h3 class="text-xl font-bold mt-2 mb-3">
                                                {{ $item->title }}
                                            </h3>

                                            <p class="text-sm text-muted-blue leading-7">
                                                {{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($item->content), 150) }}
                                            </p>
                                        </div>

                                    </div>

                                </article>
                            @empty
                                <div class="bg-white rounded-xl p-8 text-center text-muted-blue">
                                    Belum ada berita terbaru.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- PENGUMUMAN -->
                    <div class="lg:col-span-5">
                        <div class="flex items-center justify-between gap-4 mb-8">
                            <div>
                                <p class="section-label mb-2">Informasi Penting</p>
                                <h2 class="text-3xl font-bold">Pengumuman</h2>
                            </div>

                            <a href="{{ url('/announcements') }}"
                                class="text-sm font-bold text-classic-navy hover:underline">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="bg-white border border-soft-gray rounded-xl divide-y divide-soft-gray">

                            @forelse($announcementsData as $announcement)
                                <article class="p-5">
                                    <span class="text-xs text-muted-blue">
                                        {{ $announcement->created_at?->format('d F Y') }}
                                    </span>

                                    <h3 class="font-bold text-base mt-2 mb-2">
                                        {{ $announcement->title }}
                                    </h3>

                                    <p class="text-sm text-muted-blue leading-6">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($announcement->content), 150) }}
                                    </p>
                                </article>
                            @empty
                                <div class="p-6 text-center text-sm text-muted-blue">
                                    Belum ada pengumuman.
                                </div>
                            @endforelse

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- USULAN BUKU -->
        <section id="usulan-buku" class="bg-classic-navy text-white py-16 lg:py-20">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                    <div>
                        <p class="text-slate-300 text-xs font-bold tracking-widest uppercase mb-4">
                            Berkontribusi untuk Perpustakaan
                        </p>

                        <h2 class="text-3xl lg:text-5xl font-bold leading-tight mb-6">
                            Belum Menemukan Buku yang Anda Butuhkan?
                        </h2>

                        <p class="text-slate-200 leading-8 mb-8">
                            Sampaikan usulan pengadaan buku baru agar koleksi perpustakaan
                            semakin lengkap dan sesuai dengan kebutuhan akademik mahasiswa.
                        </p>

                        <a href="{{ url('/book-requests/create') }}"
                            class="inline-flex items-center gap-3 bg-white text-deep-navy px-7 py-4 rounded-lg font-bold hover:bg-slate-200 transition">
                            <span class="material-symbols-outlined">post_add</span>
                            Ajukan Usulan Buku
                        </a>
                    </div>

                    <!-- KONTAK -->
                    <div id="kontak" class="bg-white text-deep-navy rounded-2xl p-7 sm:p-9 shadow-xl">

                        <p class="section-label mb-3">Hubungi Kami</p>
                        <h3 class="text-2xl font-bold mb-7">Informasi & Kontak</h3>

                        <div class="space-y-6">

                            <div class="flex gap-4">
                                <div
                                    class="w-11 h-11 shrink-0 rounded-lg bg-slate-100 text-classic-navy flex items-center justify-center">
                                    <span class="material-symbols-outlined">location_on</span>
                                </div>

                                <div>
                                    <p class="font-bold text-sm mb-1">Alamat Perpustakaan</p>
                                    <p class="text-sm text-muted-blue leading-6">
                                        {{ $institution->address ?? 'Alamat perpustakaan belum tersedia.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-11 h-11 shrink-0 rounded-lg bg-slate-100 text-classic-navy flex items-center justify-center">
                                    <span class="material-symbols-outlined">call</span>
                                </div>

                                <div>
                                    <p class="font-bold text-sm mb-1">Nomor Telepon</p>
                                    <p class="text-sm text-muted-blue">
                                        {{ $institution->phone ?? 'Belum tersedia.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-11 h-11 shrink-0 rounded-lg bg-slate-100 text-classic-navy flex items-center justify-center">
                                    <span class="material-symbols-outlined">mail</span>
                                </div>

                                <div>
                                    <p class="font-bold text-sm mb-1">Email</p>
                                    <p class="text-sm text-muted-blue break-all">
                                        {{ $institution->email ?? 'Belum tersedia.' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <div
                                    class="w-11 h-11 shrink-0 rounded-lg bg-slate-100 text-classic-navy flex items-center justify-center">
                                    <span class="material-symbols-outlined">language</span>
                                </div>

                                <div>
                                    <p class="font-bold text-sm mb-1">Website</p>
                                    @if ($institution && $institution->website)
                                        <a href="{{ $institution->website }}" target="_blank"
                                            rel="noopener noreferrer"
                                            class="text-sm text-classic-navy hover:underline break-all">
                                            {{ $institution->website }}
                                        </a>
                                    @else
                                        <p class="text-sm text-muted-blue">Belum tersedia.</p>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navigasi anchor agar perpindahan section lebih halus.
            document.querySelectorAll('a[href^="#"]').forEach(function(link) {
                link.addEventListener('click', function(event) {
                    const targetId = this.getAttribute('href');

                    if (!targetId || targetId === '#') {
                        event.preventDefault();
                        return;
                    }

                    const target = document.querySelector(targetId);

                    if (target) {
                        event.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>

</body>

</html>
