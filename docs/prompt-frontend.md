# PROMPT IMPLEMENTASI FRONTEND
## PORTAL PERPUSTAKAAN CENDEKIA

Berdasarkan PRD, AGENTS.md, hasil analisis workspace, dan desain Google Stitch yang telah diekspor, bangun frontend Portal Perpustakaan Cendekia.

### 1. Identitas

- Nama: Sazkia Aprilia Azzahra
- NIM: C030325101
- Project: 22
- Institusi: Perpustakaan Cendekia.

### 2. Teknologi Wajib

- Laravel 13.
- Blade Template Engine.
- Tailwind CSS.
- Alpine.js.
- JavaScript jika diperlukan.

Jangan mengganti teknologi wajib dengan React, Vue, Bootstrap, atau framework lainnya.

Jika Laravel belum tersedia, laporkan kondisi tersebut dan jangan menganggap aplikasi Laravel sudah terpasang.

### 3. Referensi Desain

Gunakan seluruh desain di folder design/ sebagai acuan visual.

Pertahankan identitas warna:

- Deep Navy: #0F172A.
- Classic Navy: #1E3A5F.
- Muted Blue: #334E68.
- Soft Gray: #E5E7EB.
- Light Gray: #F3F4F6.
- White: #FFFFFF.

Font:

- Playfair Display untuk heading.
- Plus Jakarta Sans untuk body.

Jangan mengembalikan warna hijau atau emas.

### 4. Halaman Publik

Implementasikan:

1. Beranda.
2. Profil perpustakaan.
3. Sambutan kepala perpustakaan.
4. Visi dan misi.
5. Program studi.
6. Fasilitas.
7. Berita.
8. Pengumuman.
9. Katalog koleksi buku.
10. Detail buku.
11. Form usulan buku.
12. Kontak.

### 5. Komponen Beranda

Beranda harus memiliki:

- Navbar.
- Hero section.
- Search buku.
- Statistik perpustakaan.
- Sambutan kepala perpustakaan.
- Koleksi buku pilihan.
- Berita terbaru.
- Pengumuman.
- Visi dan misi.
- Program studi.
- Fasilitas.
- Footer.

### 6. Modul Khusus

Katalog buku:

- Menampilkan sampul buku.
- Judul.
- Penulis.
- Kategori.
- Status ketersediaan.
- Tombol detail.
- Search dan filter.

Usulan buku:

- Nama pengusul.
- Email.
- NIM.
- Judul buku.
- Penulis.
- Penerbit.
- Alasan pengajuan.
- Tombol kirim.

### 7. Halaman Admin

Siapkan desain frontend:

- Login admin.
- Dashboard.
- Kelola buku.
- Tambah buku.
- Edit buku.
- Kelola usulan buku.
- Detail usulan buku.

### 8. Aturan Implementasi

- Gunakan Blade layouts dan reusable components.
- Gunakan Tailwind CSS untuk seluruh styling.
- Gunakan Alpine.js untuk dropdown, mobile menu, modal, dan interaksi.
- Pisahkan kode berdasarkan tanggung jawab.
- Gunakan named routes.
- Jangan menaruh seluruh halaman dalam satu file.
- Pertahankan desain Stitch.
- Jangan mengarang data atau hasil pengujian.

### 9. Responsivitas

Pastikan desain bekerja pada:

- Mobile: 360px.
- Desktop: 1366px.

Hindari horizontal overflow dan pastikan navigasi mudah digunakan.

### 10. Hasil Pekerjaan

Bangun halaman publik terlebih dahulu.

Setelah selesai, laporkan:

1. File yang dibuat.
2. Halaman yang berhasil diimplementasikan.
3. Komponen yang dibuat.
4. Teknologi yang digunakan.
5. Fitur interaktif yang tersedia.
6. Halaman yang belum selesai.
7. Kendala implementasi.

Jangan menghapus dokumentasi dan hasil ekspor Stitch.