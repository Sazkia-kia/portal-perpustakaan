<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Usulan Buku | Perpustakaan Cendekia</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">

    <style>
        [x-cloak] {
            display: none !important;
        }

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

        .form-input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #0F172A;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #1E3A5F;
            box-shadow: 0 0 0 3px rgba(30, 58, 95, .12);
        }

        .form-input::placeholder {
            color: #94a3b8;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 8px;
        }

        .form-error {
            color: #b91c1c;
            font-size: 12px;
            margin-top: 6px;
        }

        .submit-button {
            transition: all .2s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(15, 23, 42, .18);
        }
    </style>
</head>

<body class="bg-light-gray text-deep-navy antialiased overflow-x-hidden">

    <!-- NAVBAR -->
    @include('components.navbar')

    <main>

        <!-- HERO SECTION -->
        <section class="bg-deep-navy text-white py-16 md:py-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="max-w-3xl">

                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-8 h-px bg-white"></span>

                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-gray-300">
                            Partisipasi dan Kontribusi
                        </span>
                    </div>

                    <h1 class="font-display text-4xl md:text-6xl font-bold leading-tight">
                        Usulan Pengadaan Buku
                    </h1>

                    <p class="text-gray-300 text-sm md:text-lg leading-relaxed mt-6 max-w-2xl">
                        Bantu kami melengkapi koleksi perpustakaan dengan mengusulkan
                        buku yang kamu butuhkan. Setiap usulan akan ditinjau oleh
                        administrator perpustakaan.
                    </p>

                    <div class="flex items-center gap-2 mt-7 text-sm text-gray-300">
                        <span class="material-symbols-outlined text-lg">info</span>
                        <span>Isi formulir dengan informasi buku yang lengkap.</span>
                    </div>

                </div>

            </div>

        </section>

        <!-- FORM SECTION -->
        <section class="py-14 md:py-20">

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                    <!-- LEFT INFORMATION -->
                    <div class="lg:col-span-1">

                        <span class="text-xs font-bold tracking-[0.2em] uppercase text-muted-blue">
                            Sampaikan Kebutuhanmu
                        </span>

                        <h2 class="font-display text-3xl font-bold text-deep-navy mt-3 leading-tight">
                            Bantu Kami Mengembangkan Koleksi
                        </h2>

                        <p class="text-sm text-muted-blue leading-relaxed mt-5">
                            Perpustakaan Cendekia terbuka terhadap berbagai usulan
                            buku untuk mendukung kegiatan belajar, penelitian,
                            dan pengembangan pengetahuan.
                        </p>

                        <!-- INFORMATION CARD -->
                        <div class="bg-white rounded-xl border border-gray-200 p-6 mt-7 shadow-sm">

                            <div class="flex items-center gap-3 mb-5">
                                <div
                                    class="w-11 h-11 bg-blue-50 rounded-lg flex items-center justify-center text-classic-navy">
                                    <span class="material-symbols-outlined text-2xl">menu_book</span>
                                </div>

                                <h3 class="font-display text-xl font-bold text-deep-navy">
                                    Panduan Usulan
                                </h3>
                            </div>

                            <div class="space-y-5">

                                <div class="flex gap-3">
                                    <span class="material-symbols-outlined text-classic-navy">edit_document</span>
                                    <div>
                                        <p class="text-sm font-bold text-deep-navy">Lengkapi Data Buku</p>
                                        <p class="text-xs text-muted-blue mt-1 leading-relaxed">
                                            Cantumkan judul, penulis, dan penerbit buku.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-3">
                                    <span class="material-symbols-outlined text-classic-navy">send</span>
                                    <div>
                                        <p class="text-sm font-bold text-deep-navy">Kirim Usulan</p>
                                        <p class="text-xs text-muted-blue mt-1 leading-relaxed">
                                            Pastikan semua informasi sudah benar sebelum dikirim.
                                        </p>
                                    </div>
                                </div>

                                <div class="flex gap-3">
                                    <span class="material-symbols-outlined text-classic-navy">fact_check</span>
                                    <div>
                                        <p class="text-sm font-bold text-deep-navy">Menunggu Peninjauan</p>
                                        <p class="text-xs text-muted-blue mt-1 leading-relaxed">
                                            Administrator akan meninjau usulan yang masuk.
                                        </p>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <!-- HELP CARD -->
                        <div class="bg-deep-navy text-white rounded-xl p-6 mt-5">

                            <span class="material-symbols-outlined text-3xl">
                                support_agent
                            </span>

                            <h3 class="font-display text-xl font-bold mt-3">
                                Butuh Bantuan?
                            </h3>

                            <p class="text-sm text-gray-300 mt-2 leading-relaxed">
                                Hubungi perpustakaan apabila kamu memiliki pertanyaan
                                mengenai pengadaan koleksi buku.
                            </p>

                            <a href="{{ route('kontak') }}"
                                class="inline-flex items-center gap-2 text-sm font-semibold mt-5 hover:text-gray-300 transition">
                                Hubungi Kami
                                <span class="material-symbols-outlined text-lg">arrow_forward</span>
                            </a>

                        </div>

                    </div>

                    <!-- FORM CARD -->
                    <div class="lg:col-span-2">

                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">

                            <!-- FORM HEADER -->
                            <div class="bg-deep-navy text-white px-6 md:px-8 py-6">

                                <h2 class="font-display text-2xl md:text-3xl font-bold">
                                    Formulir Usulan Buku
                                </h2>

                                <p class="text-sm text-gray-300 mt-2">
                                    Silakan lengkapi seluruh kolom yang bertanda bintang (*).
                                </p>

                            </div>

                            <!-- FORM BODY -->
                            <div class="p-6 md:p-8">

                                <!-- SUCCESS MESSAGE -->
                                @if (session('success'))
                                    <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 flex gap-3">
                                        <span class="material-symbols-outlined text-green-700">check_circle</span>
                                        <p class="text-sm text-green-800">
                                            {{ session('success') }}
                                        </p>
                                    </div>
                                @endif

                                <!-- ERROR MESSAGE -->
                                @if ($errors->any())
                                    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
                                        <div class="flex items-center gap-2 text-red-800 font-semibold text-sm">
                                            <span class="material-symbols-outlined">error</span>
                                            Terdapat kesalahan pada formulir.
                                        </div>

                                        <ul class="list-disc list-inside mt-2 text-xs text-red-700 space-y-1">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('book-requests.store') }}" method="POST" class="space-y-6">

                                    @csrf

                                    <!-- PERSONAL INFORMATION -->
                                    <div>

                                        <div class="flex items-center gap-2 mb-5">
                                            <span class="material-symbols-outlined text-classic-navy">person</span>
                                            <h3 class="font-display text-xl font-bold text-deep-navy">
                                                Informasi Pengusul
                                            </h3>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                            <!-- NAME -->
                                            <div>
                                                <label for="requester_name" class="form-label">
                                                    Nama Lengkap <span class="text-red-600">*</span>
                                                </label>

                                                <input id="requester_name" type="text" name="requester_name"
                                                    value="{{ old('requester_name') }}" class="form-input"
                                                    placeholder="Masukkan nama lengkap" maxlength="255" required>

                                                @error('requester_name')
                                                    <p class="form-error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- EMAIL -->
                                            <div>
                                                <label for="email" class="form-label">
                                                    Email <span class="text-red-600">*</span>
                                                </label>

                                                <input id="email" type="email" name="email"
                                                    value="{{ old('email') }}" class="form-input"
                                                    placeholder="nama@email.com" maxlength="255" required>

                                                @error('email')
                                                    <p class="form-error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- STUDENT ID -->
                                            <div class="md:col-span-2">
                                                <label for="student_id" class="form-label">
                                                    NIM / Nomor Identitas
                                                    <span class="text-red-600">*</span>
                                                </label>

                                                <input id="student_id" type="text" name="student_id"
                                                    value="{{ old('student_id') }}" class="form-input"
                                                    placeholder="Masukkan NIM atau nomor identitas" maxlength="50"
                                                    required>

                                                @error('student_id')
                                                    <p class="form-error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                        </div>

                                    </div>

                                    <div class="border-t border-gray-200"></div>

                                    <!-- BOOK INFORMATION -->
                                    <div>

                                        <div class="flex items-center gap-2 mb-5">
                                            <span class="material-symbols-outlined text-classic-navy">menu_book</span>

                                            <h3 class="font-display text-xl font-bold text-deep-navy">
                                                Informasi Buku
                                            </h3>
                                        </div>

                                        <div class="space-y-5">

                                            <!-- TITLE -->
                                            <div>
                                                <label for="book_title" class="form-label">
                                                    Judul Buku <span class="text-red-600">*</span>
                                                </label>

                                                <input id="book_title" type="text" name="book_title"
                                                    value="{{ old('book_title') }}" class="form-input"
                                                    placeholder="Masukkan judul buku yang diusulkan" maxlength="255"
                                                    required>

                                                @error('book_title')
                                                    <p class="form-error">{{ $message }}</p>
                                                @enderror
                                            </div>

                                            <!-- AUTHOR AND PUBLISHER -->
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                                                <div>
                                                    <label for="author" class="form-label">
                                                        Penulis <span class="text-red-600">*</span>
                                                    </label>

                                                    <input id="author" type="text" name="author"
                                                        value="{{ old('author') }}" class="form-input"
                                                        placeholder="Nama penulis" maxlength="255" required>

                                                    @error('author')
                                                        <p class="form-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                                <div>
                                                    <label for="publisher" class="form-label">
                                                        Penerbit <span class="text-red-600">*</span>
                                                    </label>

                                                    <input id="publisher" type="text" name="publisher"
                                                        value="{{ old('publisher') }}" class="form-input"
                                                        placeholder="Nama penerbit" maxlength="255" required>

                                                    @error('publisher')
                                                        <p class="form-error">{{ $message }}</p>
                                                    @enderror
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="border-t border-gray-200"></div>

                                    <!-- REASON -->
                                    <div>

                                        <div class="flex items-center gap-2 mb-5">
                                            <span
                                                class="material-symbols-outlined text-classic-navy">description</span>

                                            <h3 class="font-display text-xl font-bold text-deep-navy">
                                                Alasan Pengajuan
                                            </h3>
                                        </div>

                                        <label for="reason" class="form-label">
                                            Mengapa buku ini perlu ditambahkan?
                                            <span class="text-red-600">*</span>
                                        </label>

                                        <textarea id="reason" name="reason" rows="5" maxlength="2000" class="form-input resize-y"
                                            placeholder="Jelaskan alasan dan manfaat buku ini bagi kegiatan belajar atau penelitian..." required>{{ old('reason') }}</textarea>

                                        @error('reason')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror

                                    </div>

                                    <!-- TERMS -->
                                    <div class="bg-light-gray rounded-lg p-4 flex items-start gap-3">

                                        <span class="material-symbols-outlined text-classic-navy mt-0.5">
                                            info
                                        </span>

                                        <p class="text-xs text-muted-blue leading-relaxed">
                                            Dengan mengirimkan formulir ini, kamu menyatakan bahwa
                                            informasi yang diberikan sudah benar. Setiap usulan
                                            akan ditinjau oleh administrator dan tidak menjamin
                                            buku langsung tersedia di perpustakaan.
                                        </p>

                                    </div>

                                    <!-- BUTTONS -->
                                    <div class="flex flex-col sm:flex-row gap-3 pt-2">

                                        <button type="submit"
                                            class="submit-button flex-1 inline-flex items-center justify-center gap-2 bg-classic-navy text-white rounded-lg px-6 py-3.5 font-semibold text-sm hover:bg-deep-navy">

                                            <span class="material-symbols-outlined text-lg">
                                                send
                                            </span>

                                            Kirim Usulan Buku

                                        </button>

                                        <button type="reset"
                                            class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-lg border border-gray-300 text-muted-blue font-semibold text-sm hover:bg-gray-100 transition">

                                            <span class="material-symbols-outlined text-lg">
                                                refresh
                                            </span>

                                            Reset Form

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    @include('components.footer')

</body>

</html>
