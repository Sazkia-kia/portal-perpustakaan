<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Katalog Buku - Perpustakaan Cendekia</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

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

        h1,
        h2,
        h3 {
            font-family: 'Playfair Display', serif;
        }

        .book-card {
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(15, 23, 42, .10);
        }

        .book-cover {
            height: 270px;
            object-fit: cover;
            width: 100%;
        }

        .search-input:focus {
            outline: none;
            border-color: #1E3A5F;
            box-shadow: 0 0 0 3px rgba(30, 58, 95, .12);
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-light-gray antialiased">

    @php
        $bookRows = $books ?? collect();

        $bookRows = $bookRows instanceof \Illuminate\Pagination\AbstractPaginator ? $bookRows->items() : $bookRows;

        $bookRows = collect($bookRows);

        $categoryOptions = $categories ?? $bookRows->pluck('category')->filter()->unique()->sort()->values();

        $getBookImage = function ($path) {
            $fallback = asset('images/featured-book-1.jpg');

            if (empty($path)) {
                return $fallback;
            }

            $path = trim(str_replace('\\', '/', $path));

            if (preg_match('/^https?:\/\//i', $path)) {
                return $path;
            }

            $path = ltrim($path, '/');

            if (str_starts_with($path, 'public/')) {
                $path = substr($path, 7);
            }

            if (str_starts_with($path, 'storage/')) {
                return asset($path);
            }

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->url($path);
            }

            if (file_exists(public_path($path))) {
                return asset($path);
            }

            if (file_exists(public_path('images/' . basename($path)))) {
                return asset('images/' . basename($path));
            }

            return $fallback;
        };
    @endphp

    @include('components.navbar')

    <main>

        <!-- Page Header -->
        <section class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">

                    <div>
                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                            Koleksi Perpustakaan
                        </span>

                        <h1 class="text-3xl md:text-4xl font-bold text-deep-navy mt-3">
                            Katalog Koleksi Buku
                        </h1>

                        <p class="text-muted-blue mt-3 max-w-xl leading-relaxed">
                            Temukan buku favorit Anda, jelajahi berbagai kategori,
                            dan akses referensi akademik untuk mendukung kegiatan belajar dan penelitian.
                        </p>
                    </div>

                    <div class="text-sm text-muted-blue">
                        <span class="font-semibold text-classic-navy">
                            {{ $books instanceof \Illuminate\Pagination\AbstractPaginator ? $books->total() : $bookRows->count() }}
                        </span>
                        koleksi buku
                    </div>

                </div>

                <!-- Search and Filter -->
                <form action="{{ url('/books') }}" method="GET" class="mt-8 bg-light-gray p-4 md:p-5 rounded-xl">

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

                        <div class="md:col-span-7">
                            <label for="bookSearch" class="block text-sm font-semibold mb-2">
                                Cari Buku
                            </label>

                            <input type="search" id="bookSearch" name="search" value="{{ request('search') }}"
                                placeholder="Cari judul, penulis, atau ISBN..."
                                class="search-input w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-sm">
                        </div>

                        <div class="md:col-span-3">
                            <label for="categoryFilter" class="block text-sm font-semibold mb-2">
                                Kategori
                            </label>

                            <select id="categoryFilter" name="category"
                                class="search-input w-full bg-white border border-gray-300 rounded-lg px-4 py-3 text-sm">
                                <option value="">Semua Kategori</option>

                                @foreach ($categoryOptions as $category)
                                    <option value="{{ $category }}" @selected(request('category') == $category)>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2 flex items-end">
                            <button type="submit"
                                class="w-full bg-classic-navy hover:bg-deep-navy text-white rounded-lg px-5 py-3 font-semibold text-sm transition">
                                Cari Koleksi
                            </button>
                        </div>

                    </div>

                    @if (request()->hasAny(['search', 'category']))
                        <div class="mt-3">
                            <a href="{{ url('/books') }}" class="text-sm text-classic-navy hover:underline">
                                Reset pencarian
                            </a>
                        </div>
                    @endif

                </form>

            </div>
        </section>

        <!-- Book Catalog -->
        <section class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="flex items-center justify-between mb-7">
                    <div>
                        <h2 class="text-2xl font-bold text-deep-navy">
                            Semua Koleksi
                        </h2>

                        <p class="text-sm text-muted-blue mt-1">
                            Pilihan referensi akademik dan bacaan umum.
                        </p>
                    </div>
                </div>

                @if ($bookRows->isNotEmpty())

                    <div id="bookGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

                        @foreach ($bookRows as $book)
                            @php
                                $image = $getBookImage($book->cover_image ?? null);
                                $available = ($book->stock ?? 0) > 0;
                            @endphp

                            <article
                                class="book-card bg-white rounded-xl border border-gray-200 overflow-hidden flex flex-col h-full"
                                data-title="{{ strtolower($book->title ?? '') }}"
                                data-author="{{ strtolower($book->author ?? '') }}"
                                data-isbn="{{ strtolower($book->isbn ?? '') }}"
                                data-category="{{ strtolower($book->category ?? '') }}"
                                >

                                <!-- Cover -->
                                <div class="bg-gray-100 overflow-hidden relative">

                                    <img src="{{ $image }}" alt="Sampul {{ $book->title }}" class="book-cover"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('images/library-bookshelves.jpg') }}';">

                                    <span
                                        class="absolute top-3 left-3 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $available ? 'bg-white text-green-700' : 'bg-white text-red-600' }}">
                                        {{ $available ? 'Tersedia' : 'Stok Habis' }}
                                    </span>

                                </div>

                                <!-- Book Information -->
                                <div class="p-5 flex flex-col flex-1">

                                    <span class="text-xs font-semibold text-muted-blue uppercase tracking-wide">
                                        {{ $book->category ?? 'Umum' }}
                                    </span>

                                    <h3 class="font-bold text-lg text-deep-navy mt-2 leading-snug line-clamp-2">
                                        {{ $book->title }}
                                    </h3>

                                    <p class="text-sm text-muted-blue mt-2">
                                        {{ $book->author ?? 'Penulis tidak diketahui' }}
                                    </p>

                                    @if (!empty($book->publisher))
                                        <p class="text-xs text-gray-500 mt-2">
                                            Penerbit: {{ $book->publisher }}
                                        </p>
                                    @endif

                                    <div class="border-t border-gray-100 mt-4 pt-4 flex justify-between items-center">

                                        <span class="text-xs text-muted-blue">
                                            Stok: {{ $book->stock ?? 0 }}
                                        </span>

                                        <span class="text-xs font-semibold text-classic-navy">
                                            {{ $book->publication_year ?? '-' }}
                                        </span>

                                    </div>

                                    <a href="{{ url('/books') }}" class="block w-full text-center mt-auto pt-3">
                                        <span
                                            class="block w-full bg-classic-navy hover:bg-deep-navy text-white rounded-lg px-4 py-3 font-semibold text-sm transition">
                                            Lihat Katalog
                                        </span>
                                    </a>

                                </div>

                            </article>
                        @endforeach

                    </div>

                    <!-- Empty Search Result -->
                    <div id="emptySearch" class="hidden text-center py-16">
                        <div class="text-4xl mb-4">📚</div>
                        <h3 class="text-xl font-bold text-deep-navy">
                            Buku tidak ditemukan
                        </h3>
                        <p class="text-muted-blue mt-2">
                            Coba gunakan kata kunci atau kategori lainnya.
                        </p>
                    </div>

                    <!-- Laravel Pagination -->
                    @if ($books instanceof \Illuminate\Pagination\AbstractPaginator)
                        <div class="mt-10">
                            {{ $books->withQueryString()->links() }}
                        </div>
                    @endif
                @else
                    <div class="bg-white rounded-xl border border-gray-200 text-center py-20 px-5">
                        <div class="text-5xl mb-5">📚</div>

                        <h3 class="text-xl font-bold text-deep-navy">
                            Belum Ada Koleksi Buku
                        </h3>

                        <p class="text-muted-blue mt-2">
                            Koleksi buku akan ditampilkan setelah data ditambahkan.
                        </p>
                    </div>

                @endif

            </div>
        </section>

    </main>

    @include('components.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('bookSearch');
            const categoryFilter = document.getElementById('categoryFilter');
            const bookCards = document.querySelectorAll('.book-card');
            const emptySearch = document.getElementById('emptySearch');

            function filterBooks() {
                const keyword = (searchInput?.value || '').toLowerCase().trim();
                const category = (categoryFilter?.value || '').toLowerCase().trim();

                let visibleCount = 0;

                bookCards.forEach(card => {
                    const title = card.dataset.title || '';
                    const author = card.dataset.author || '';
                    const isbn = card.dataset.isbn || '';
                    const bookCategory = card.dataset.category || '';

                    const matchesKeyword =
                        title.includes(keyword) ||
                        author.includes(keyword) ||
                        isbn.includes(keyword);

                    const matchesCategory =
                        category === '' || bookCategory === category;

                    const visible = matchesKeyword && matchesCategory;

                    card.classList.toggle('hidden', !visible);

                    if (visible) visibleCount++;
                });

                if (emptySearch) {
                    emptySearch.classList.toggle('hidden', visibleCount !== 0);
                }
            }

            searchInput?.addEventListener('input', filterBooks);
            categoryFilter?.addEventListener('change', filterBooks);
        });
    </script>

</body>

</html>
