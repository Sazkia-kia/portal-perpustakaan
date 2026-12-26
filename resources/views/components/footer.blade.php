
<footer class="bg-deep-navy text-white">

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 pt-14 pb-10">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 lg:gap-12">

            <!-- Brand -->
            <div class="lg:col-span-1">

                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-5">

                    <div class="w-12 h-12 rounded-xl bg-classic-navy border border-muted-blue flex items-center justify-center shadow-lg">

                        <svg class="w-6 h-6 text-white" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.7" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
                            <path d="M12 6v7M9 9.5h6"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-display text-xl font-bold tracking-wide">
                            Cendekia
                        </h3>
                        <p class="text-xs text-gray-400 mt-1">
                            University Library
                        </p>
                    </div>

                </a>

                <p class="text-sm text-gray-400 leading-relaxed mb-5">
                    Pusat sumber informasi dan pengetahuan akademik
                    untuk mendukung pembelajaran, penelitian,
                    dan pengembangan ilmu pengetahuan.
                </p>

                <div class="flex items-center gap-2 text-sm text-gray-400">
                    <svg class="w-4 h-4 text-gray-300" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.08 3h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.7 2.8a2 2 0 0 1-.45 2.11L9.06 10.9a16 16 0 0 0 4.04 4.04l1.27-1.27a2 2 0 0 1 2.11-.45c.9.35 1.84.58 2.8.7A2 2 0 0 1 22 16.92Z"/>
                    </svg>
                    <span>Perpustakaan Cendekia</span>
                </div>

            </div>

            <!-- Navigation -->
            <div>

                <h4 class="font-bold text-white text-sm mb-5">
                    Navigasi
                </h4>

                <ul class="space-y-3 text-sm text-gray-400">

                    <li>
                        <a href="{{ url('/') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Beranda
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/books') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Katalog Buku
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/program-studi') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Program Studi
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/fasilitas') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Fasilitas
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/news') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Berita
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/announcements') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Pengumuman
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Services -->
            <div>

                <h4 class="font-bold text-white text-sm mb-5">
                    Layanan Perpustakaan
                </h4>

                <ul class="space-y-3 text-sm text-gray-400">

                    <li>
                        <a href="{{ url('/book-requests') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Usulan Pengadaan Buku
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/books') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Pencarian Koleksi
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/kontak') }}" class="hover:text-white hover:translate-x-1 inline-block transition-all">
                            Bantuan dan Kontak
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Contact & Social -->
            <div>

                <h4 class="font-bold text-white text-sm mb-5">
                    Hubungi Kami
                </h4>

                <div class="space-y-4">

                    <a href="mailto:perpustakaan@cendekia.ac.id"
                       class="flex items-start gap-3 text-sm text-gray-400 hover:text-white transition">

                        <svg class="w-5 h-5 shrink-0 text-gray-300" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.7" stroke-linecap="round"
                             stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>

                        <span class="break-all">
                            perpustakaan@cendekia.ac.id
                        </span>

                    </a>

                    <a href="{{ url('/kontak') }}"
                       class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition">

                        <svg class="w-5 h-5 text-gray-300" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.7" stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M12 21s8-4.5 8-11a8 8 0 1 0-16 0c0 6.5 8 11 8 11Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>

                        <span>Informasi Lokasi</span>

                    </a>

                </div>

                <!-- Social Media -->
                <h4 class="font-bold text-white text-sm mt-7 mb-4">
                    Ikuti Kami
                </h4>

                <div class="flex items-center gap-3">

                    <!-- Facebook -->
                    <a href="#"
                       aria-label="Facebook"
                       class="w-10 h-10 rounded-lg bg-classic-navy border border-muted-blue flex items-center justify-center hover:bg-white hover:text-deep-navy hover:-translate-y-1 transition-all">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M13.5 21v-8h2.7l.4-3.1h-3.1V8c0-.9.3-1.5 1.6-1.5h1.7V3.7c-.8-.1-1.6-.2-2.5-.2-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13h2.8v8h3.4Z"/>
                        </svg>

                    </a>

                    <!-- Twitter / X -->
                    <a href="#"
                       aria-label="X"
                       class="w-10 h-10 rounded-lg bg-classic-navy border border-muted-blue flex items-center justify-center hover:bg-white hover:text-deep-navy hover:-translate-y-1 transition-all">

                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.9 2H22l-6.8 7.8L23.2 22h-6.3L12 14.6 5.5 22H2.4l7.3-8.4L1.9 2h6.4l4.4 6.9L18.9 2Zm-1.1 18h1.7L7.4 3.9H5.6L17.8 20Z"/>
                        </svg>

                    </a>

                    <!-- Instagram -->
                    <a href="#"
                       aria-label="Instagram"
                       class="w-10 h-10 rounded-lg bg-classic-navy border border-muted-blue flex items-center justify-center hover:bg-white hover:text-deep-navy hover:-translate-y-1 transition-all">

                        <svg class="w-4 h-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8">
                            <rect x="3" y="3" width="18" height="18" rx="5"/>
                            <circle cx="12" cy="12" r="4"/>
                            <circle cx="18" cy="6" r="1" fill="currentColor" stroke="none"/>
                        </svg>

                    </a>

                </div>

            </div>

        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-slate-700 mt-12 pt-6">

            <div class="flex flex-col md:flex-row items-center justify-between gap-4">

                <p class="text-xs text-gray-400 text-center md:text-left">
                    © {{ date('Y') }} Perpustakaan Cendekia.
                    Seluruh hak cipta dilindungi.
                </p>

                <div class="flex items-center gap-2 text-xs text-gray-400">
                    <span>Universitas Cendekia Nusantara</span>
                    <span class="text-slate-600">|</span>
                    <span>Portal Perpustakaan</span>
                </div>

            </div>

        </div>

    </div>

</footer>
