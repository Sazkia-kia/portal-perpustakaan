# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# PORTAL PERPUSTAKAAN CENDEKIA

## 1. IDENTITAS PROJECT

| Keterangan | Informasi |
|---|---|
| Nama Mahasiswa | Sazkia Aprilia Azzahra |
| NIM | C030325101 |
| Nomor Absen | 22 |
| Program Studi | D3 Teknik Informatika |
| Mata Kuliah | WEB (Praktik IMK) |
| Semester | III |
| Dosen Pengampu | Arifin Noor Asyikin |
| Jenis Project | Portal Perpustakaan Kampus |
| Modul Khusus | Katalog Koleksi dan Usulan Buku |

## 2. LATAR BELAKANG

Perpustakaan kampus merupakan salah satu fasilitas akademik yang menyediakan berbagai sumber informasi dan referensi untuk mendukung proses pembelajaran mahasiswa dan dosen.

Dalam pengelolaannya, informasi mengenai koleksi buku, fasilitas, berita, dan pengumuman perlu disampaikan melalui media yang mudah diakses.

Portal Perpustakaan Cendekia dikembangkan sebagai sistem informasi berbasis website untuk menyediakan informasi perpustakaan secara terpusat. Website ini juga menyediakan katalog buku digital yang dapat dicari oleh pengunjung serta formulir usulan pengadaan buku secara online.

## 3. TUJUAN PROJECT

1. Menyediakan informasi perpustakaan secara digital dan terpusat.
2. Memudahkan pengunjung mencari koleksi buku.
3. Menyediakan fitur pencarian dan filter kategori buku.
4. Memudahkan pengunjung mengajukan usulan pengadaan buku.
5. Mempermudah administrator mengelola informasi dan koleksi perpustakaan.
6. Menghasilkan website yang responsif dan mudah digunakan.

## 4. TARGET PENGGUNA

### 4.1 Pengunjung

Mahasiswa, dosen, dan masyarakat umum yang ingin memperoleh informasi mengenai perpustakaan dan koleksi buku.

### 4.2 Administrator

Petugas perpustakaan yang bertanggung jawab mengelola informasi website, koleksi buku, dan usulan pengadaan buku.

## 5. RUANG LINGKUP SISTEM

### 5.1 Fitur Halaman Publik

1. Beranda
   - Hero section.
   - Sambutan kepala perpustakaan.
   - Statistik koleksi buku.
   - Buku unggulan.
   - Berita terbaru.
   - Pengumuman terbaru.
   - Ringkasan visi dan misi.
   - Informasi program studi.
   - Informasi fasilitas.
   - Footer.

2. Profil Perpustakaan
   - Sejarah dan profil institusi.
   - Sambutan kepala perpustakaan.

3. Visi dan Misi
   - Menampilkan visi.
   - Menampilkan daftar misi.

4. Program Studi
   - Menampilkan daftar program studi.

5. Fasilitas
   - Menampilkan fasilitas perpustakaan.

6. Berita
   - Daftar berita.
   - Detail berita.

7. Pengumuman
   - Daftar pengumuman.
   - Informasi pengumuman.

8. Katalog Buku
   - Menampilkan koleksi buku.
   - Pencarian berdasarkan judul dan penulis.
   - Filter berdasarkan kategori.
   - Informasi ketersediaan.
   - Pagination.

9. Detail Buku
   - Sampul buku.
   - Judul buku.
   - Penulis.
   - Penerbit.
   - Tahun terbit.
   - ISBN.
   - Kategori.
   - Deskripsi.
   - Jumlah stok.

10. Usulan Buku
    - Form pengajuan buku.
    - Validasi input.
    - Notifikasi keberhasilan pengajuan.

11. Kontak
    - Alamat perpustakaan.
    - Email.
    - Nomor telepon.
    - Jam operasional.

### 5.2 Fitur Administrator

1. Login dan logout.
2. Dashboard statistik.
3. Kelola profil perpustakaan.
4. Kelola sambutan kepala perpustakaan.
5. Kelola visi dan misi.
6. CRUD program studi.
7. CRUD fasilitas.
8. CRUD berita.
9. CRUD pengumuman.
10. CRUD katalog buku.
11. Melihat daftar usulan buku.
12. Mengubah status usulan buku.
13. Melihat detail usulan buku.
14. Menghapus data usulan yang tidak diperlukan.

## 6. HAK AKSES PENGGUNA

### 6.1 Pengunjung

Pengunjung dapat:

- Mengakses seluruh halaman publik tanpa login.
- Melihat informasi perpustakaan.
- Melihat berita dan pengumuman.
- Mencari dan memfilter koleksi buku.
- Melihat detail buku.
- Mengirimkan usulan pengadaan buku.

Pengunjung tidak dapat mengakses dashboard administrator atau mengubah data sistem.

### 6.2 Administrator

Administrator dapat:

- Login dan logout.
- Mengakses dashboard.
- Menambah, melihat, mengubah, dan menghapus data.
- Mengelola seluruh koleksi buku.
- Melihat dan mengelola usulan buku.
- Mengubah status usulan menjadi pending, approved, atau rejected.

Seluruh halaman administrasi harus dilindungi autentikasi dan otorisasi.

## 7. MODUL KHUSUS PROJECT

### 7.1 Katalog Koleksi Buku

Modul ini digunakan untuk menampilkan informasi koleksi buku yang tersedia di perpustakaan.

Data buku terdiri dari:

- Judul buku.
- Slug.
- Penulis.
- Penerbit.
- Tahun terbit.
- ISBN.
- Kategori.
- Deskripsi.
- Sampul buku.
- Jumlah stok.

Fungsi utama:

- Menampilkan seluruh koleksi buku.
- Mencari buku berdasarkan judul atau penulis.
- Memfilter buku berdasarkan kategori.
- Melihat detail buku.
- Menampilkan status ketersediaan berdasarkan stok.
- Mengelola koleksi melalui dashboard administrator.

### 7.2 Form Usulan Buku

Modul ini memungkinkan pengunjung mengajukan buku yang belum tersedia atau dibutuhkan untuk menunjang pembelajaran.

Data pengajuan terdiri dari:

- Nama pengusul.
- Email.
- NIM.
- Judul buku.
- Penulis.
- Penerbit.
- Alasan pengajuan.
- Status usulan.
- Catatan administrator.

Aturan bisnis:

- Pengunjung tidak perlu login untuk mengajukan buku.
- Setiap usulan baru otomatis memiliki status pending.
- Administrator dapat menyetujui atau menolak usulan.
- Administrator dapat memberikan catatan terhadap usulan.
- Data usulan harus divalidasi sebelum disimpan.

## 8. RANCANGAN DATABASE

Database menggunakan nama db_portal_perpustakaan.

Tabel yang digunakan:

1. users
2. institution_profiles
3. director_messages
4. vision_missions
5. study_programs
6. facilities
7. news
8. announcements
9. books
10. book_requests

### 8.1 Tabel books

| Kolom | Tipe |
|---|---|
| id | BIGINT |
| title | VARCHAR |
| slug | VARCHAR |
| author | VARCHAR |
| publisher | VARCHAR |
| publication_year | INTEGER |
| isbn | VARCHAR |
| category | VARCHAR |
| description | TEXT |
| cover_image | VARCHAR |
| stock | INTEGER |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

### 8.2 Tabel book_requests

| Kolom | Tipe |
|---|---|
| id | BIGINT |
| requester_name | VARCHAR |
| email | VARCHAR |
| student_id | VARCHAR |
| book_title | VARCHAR |
| author | VARCHAR |
| publisher | VARCHAR |
| reason | TEXT |
| status | VARCHAR |
| admin_notes | TEXT |
| created_at | TIMESTAMP |
| updated_at | TIMESTAMP |

## 9. KEBUTUHAN NONFUNGSIONAL

1. Website harus responsif pada ukuran 360px dan 1366px.
2. Navigasi harus mudah dipahami.
3. Tampilan harus konsisten pada setiap halaman.
4. Form harus memiliki validasi input.
5. Password administrator harus disimpan menggunakan hashing.
6. Halaman admin harus dilindungi middleware.
7. Sistem harus menggunakan perlindungan CSRF.
8. Informasi sensitif tidak boleh disimpan di repository publik.
9. Halaman publik dapat diakses tanpa login.
10. Website dapat digunakan melalui browser desktop dan mobile.

## 10. TEKNOLOGI YANG DIGUNAKAN

| Teknologi | Kegunaan |
|---|---|
| Laravel 13 | Backend framework |
| Blade | Template halaman |
| Tailwind CSS | Styling |
| Alpine.js | Interaksi frontend |
| MySQL | Database lokal |
| PostgreSQL | Database online |
| Supabase | Database dan penyimpanan gambar online |
| Vercel | Deployment |
| Google Stitch | Desain antarmuka |
| Antigravity IDE | Pengembangan project |
| OpenCode | AI coding agent |
| Git | Version control |
| GitHub | Repository project |

## 11. KONSEP DESAIN UI/UX

Konsep desain menggunakan tema Modern Academic Library dengan gaya formal, elegan, bersih, dan profesional.

Palet warna:

- Deep Emerald: #064E3B
- Forest Green: #047857
- Warm Gold: #C9A66B
- Ivory: #FAF8F3
- White: #FFFFFF
- Dark Slate: #1E293B

Tipografi:

- Heading: Playfair Display.
- Body: Plus Jakarta Sans.

Komponen desain:

- Navbar responsif.
- Hero section.
- Book cards.
- Search bar.
- Category filter.
- Form input.
- Status badge.
- Dashboard sidebar.
- Data table.
- Modal konfirmasi.
- Pagination.
- Notifikasi.
- Footer.

## 12. KRITERIA KEBERHASILAN

Project dinyatakan berhasil apabila:

1. Seluruh halaman publik dapat diakses tanpa login.
2. Desain website sesuai dengan rancangan Google Stitch.
3. Tampilan responsif pada desktop dan mobile.
4. Administrator dapat login dan logout.
5. Dashboard administrator dapat diakses setelah login.
6. Seluruh fitur CRUD berjalan dengan baik.
7. Katalog buku dapat ditampilkan dan dicari.
8. Filter kategori buku berjalan.
9. Detail buku menampilkan informasi dengan benar.
10. Pengunjung dapat mengirimkan usulan buku.
11. Data usulan tersimpan di database.
12. Administrator dapat mengelola status usulan.
13. Validasi dan pembatasan hak akses berjalan.
14. Database lokal menggunakan MySQL.
15. Database online menggunakan PostgreSQL Supabase.
16. Website berhasil di-deploy ke Vercel.
17. Source code dan dokumentasi tersedia di GitHub.
18. Website dapat diuji dan didemonstrasikan.

## 13. KESIMPULAN

Portal Perpustakaan Cendekia merupakan sistem informasi berbasis web yang dirancang untuk mempermudah akses informasi perpustakaan serta pengelolaan koleksi buku. Modul katalog koleksi dan usulan buku menjadi fitur utama yang membedakan project ini dari portal institusi lainnya.