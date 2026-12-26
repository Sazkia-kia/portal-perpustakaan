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
    <a href="#" class="flex items-center gap-2 lg:gap-4 shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white rounded">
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

    <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-3">
      <a href="#koleksi" class="font-label text-label-lg text-pure-white border-b-2 border-pure-white py-1">Beranda</a>
      <a href="#koleksi" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Katalog Buku</a>
      <a href="#program-studi" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Program Studi</a>
      <a href="#fasilitas" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Fasilitas</a>
      <a href="#berita" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Berita &amp; Pengumuman</a>
      <a href="#kontak" class="font-label text-label-lg text-soft-gray hover:text-pure-white transition-colors duration-150 py-1">Kontak</a>
    </nav>

    <div class="flex items-center gap-2">
      <a href="#usulan-buku" class="hidden sm:inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-classic-navy text-pure-white border border-muted-blue font-label text-label-sm hover:bg-muted-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white transition-colors duration-150 ease-state-change">
        <span>Usulkan Buku</span>
      </a>
      <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-drawer" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded bg-classic-navy border border-muted-blue text-pure-white hover:bg-muted-blue focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white transition-colors duration-150">
        <span class="material-symbols-outlined text-lg" aria-hidden="true">menu</span>
      </button>
    </div>
  </nav>

  <nav id="mobile-nav-drawer" aria-label="Navigasi Mobile" class="lg:hidden bg-deep-navy border-t border-classic-navy px-4 py-3">
    <div class="flex flex-col gap-2">
      <a href="#" class="px-3 py-2 rounded bg-classic-navy text-pure-white font-label text-label-sm">Beranda</a>
      <a href="#" class="px-3 py-2 rounded text-soft-gray hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Katalog Buku</a>
      <a href="#" class="px-3 py-2 rounded text-soft-gray hover:bg-classic-navy:hover:text-pure-white font-label text-label-sm transition-colors duration-150">Program Studi</a>
      <a href="#" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy:hover:text-pure-white font-label text-label-sm transition-colors duration-150">Fasilitas</a>
      <a href="#" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Berita &amp; Pengumuman</a>
      <a href="#" class="px-3 py-2 rounded text-soft-gray:hover:bg-classic-navy hover:text-pure-white font-label text-label-sm transition-colors duration-150">Kontak</a>
      <div class="pt-2 mt-2 border-t border-classic-navy flex flex-col gap-1">
        <a href="#" class="w-full inline-flex items-center justify-center px-4 py-2 rounded bg-pure-white text-deep-navy font-label text-label-sm">Usulkan Buku</a>
        <a href="#" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded border border-muted-blue text-pure-white font-label text-label-sm">
          <span class="material-symbols-outlined text-md" aria-hidden="true">admin_panel_settings</span>
          <span>Portal Admin</span>
        </a>
      </div>
    </div>
  </nav>
</header>

<!-- Institution Profile -->
<section class="py-12">
  <div class="max-w-7xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-sm p-8 md:p-12">
      <div class="grid md:grid-cols-2 gap-8">
        <div>
          <h2 class="font-display text-3xl lg:text-4xl font-bold text-classic-navy mb-4">Profil Perpustakaan</h2>
          
          <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
              <p class="text-soft-gray text-sm mb-1">Nama Perpustakaan</p>
              <p class="font-bold text-classic-navy">Perpustakaan Cendekia</p>
            </div>
            <div>
              <p class="text-soft-gray text-sm mb-1">Alamat</p>
              <p class="font-bold text-classic-navy">Jl. Cendekia No. 1, Kampus Utama, Kota Akademik</p>
            </div>
          </div>
          
          <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
              <p class="text-soft-gray text-sm mb-1">Telepon</p>
              <p class="font-bold text-classic-navy">+62 21 1234 5678</p>
            </div>
            <div>
              <p class="text-soft-gray text-sm mb-1">Email</p>
              <p class="font-bold text-classic-navy">perpustakaan@cendekia.ac.id</p>
            </div>
          </div>
          
          <div>
            <p class="text-soft-gray text-sm mb-1">Website</p>
            <p class="font-bold text-classic-navy" tabindex="0" role="button" @click="toggleWebsite">
              perpustakaan.cendekia.ac.id
            </p>
          </div>
        </div>
        
        <div @click="toggleWebsite" class="pt-4 border-t border-classic-navy">
          <p class="text-soft-gray text-sm mb-1">Website Resmi</p>
          <p class="text-deep-navy font-medium cursor-pointer"> perpustakaan.cendekia.ac.id </p>
        </div>
      </div>
      
      <div>
        <h3 class="font-display text-xl lg:text-2xl font-bold text-classic-navy mb-3">Sejarah Singkat</h3>
        <p class="font-body text-muted-blue leading-relaxed">
          Perpustakaan Cendekia didirikan pada tahun 2010 dan sejak then telah menjadi sumber daya informasi utama untuk mahasiswa dan dosen Universitas Cendekia Nusantara. Dengan koleksi oltre 15.000 judul buku, perpustakaan ini terus berkembang untuk memenuhi kebutuhan akademik masyarakat kampus.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Website Stats -->
<section class="py-12 bg-light-gray">
  <div class="max-w-7xl mx-auto px-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="rounded-lg bg-pure-white shadow-sm p-4 text-center">
        <div class="text-3xl lg:text-4xl font-bold text-classic-navy" data-target="15000">0</div>
        <div class="text-soft-gray text-sm mt-1">Buku Tersedia</div>
      </div>
      <div class="rounded-lg bg-pure-white shadow-sm p-4 text-center">
        <div class="text-3xl lg:text-4xl font-bold text-classic-navy" data-target="500">0</div>
        <div class="text-soft-gray text-sm mt-1">Judul Buku</div>
      </div>
      <div class="rounded-lg bg-pure-white shadow-sm p-4 text-center">
        <div class="text-3xl lg:text-4xl font-bold text-classic-navy" data-target="200">0</div>
        <div class="text-soft-gray text-sm mt-1">Anggota</div>
      </div>
      <div class="rounded-lg bg-pure-white shadow-sm p-4 text-center">
        <div class="text-3xl lg:text-4xl font-bold text-classic-navy" data-target="50">0</div>
        <div class="text-soft-gray text-sm mt-1">Kategori</div>
      </div>
    </div>
  </div>
</section>