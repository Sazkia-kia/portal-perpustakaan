<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'Pemrograman Web Modern',
                'slug' => 'pemrograman-web-modern',
                'author' => 'Andi Wijaya',
                'publisher' => 'PT Penerbit Andi',
                'publication_year' => 2023,
                'isbn' => '978-602-256-123-4',
                'category' => 'Teknologi',
                'description' => 'Panduan komprehensif tentang pengembangan web modern menggunakan HTML5, CSS3, dan JavaScript.',
                'cover_image' => 'book-1.jpg',
                'stock' => 15,
            ],
            [
                'title' => 'Sistem Informasi Manajemen',
                'slug' => 'sistem-informasi-manajemen',
                'author' => 'Siti Nurhaliza',
                'publisher' => 'Penerbit Raja Grafindo',
                'publication_year' => 2022,
                'isbn' => '978-602-123-456-7',
                'category' => 'Sains',
                'description' => 'Pembahasan mendalam tentang desain dan implementasi sistem informasi untuk aplikasi manajemen bisnis.',
                'cover_image' => 'book-2.jpg',
                'stock' => 8,
            ],
            [
                'title' => 'Perancangan Database Relasional',
                'slug' => 'perancangan-database-relasional',
                'author' => 'Budi Santoso',
                'publisher' => 'Penerbit Informatika',
                'publication_year' => 2021,
                'isbn' => '978-602-987-654-3',
                'category' => 'Teknologi',
                'description' => 'Pelajaran tentang konsep desain database relasional, normalisasi, dan optimasi query SQL.',
                'cover_image' => 'book-3.jpg',
                'stock' => 22,
            ],
            [
                'title' => 'Metode Riset Ilmiah',
                'slug' => 'metode-riset-ilmiah',
                'author' => 'Fatmawati',
                'publisher' => 'PT Elex Media Komputindo',
                'publication_year' => 2023,
                'isbn' => '978-602-567-890-1',
                'category' => 'Sains',
                'description' => 'Panduan lengkap tentang metodologi penelitian ilmiah, dari penyusunan masalah hingga penulisan laporan akhir.',
                'cover_image' => 'book-4.jpg',
                'stock' => 30,
            ],
            [
                'title' => 'Pengantar Ilmu Komputer',
                'slug' => 'pengantar-ilmu-komputer',
                'author' => 'Reza Ahmad',
                'publisher' => 'Penerbit Andi',
                'publication_year' => 2022,
                'isbn' => '978-602-234-567-8',
                'category' => 'Teknologi',
                'description' => 'Pengantar dasar-dasar untuk pemula dalam ilmu komputer, algoritma, dan pemrograman berorientasi objek.',
                'cover_image' => 'book-5.jpg',
                'stock' => 5,
            ],
            [
                'title' => 'Buku Pintar Bahasa Inggris',
                'slug' => 'buku-pintar-bahasa-inggris',
                'author' => 'Dewi Lestari',
                'publisher' => 'Penerbit Gramedia',
                'publication_year' => 2020,
                'isbn' => '978-602-345-678-9',
                'category' => 'Bahasa',
                'description' => 'Buku pengantar untuk mempelajari bahasa Inggris dengan fokus pada grammatikal dan kosakata.',
                'cover_image' => 'book-6.jpg',
                'stock' => 12,
            ],
            [
                'title' => 'Hukum Perdata dan Sengketa',
                'slug' => 'hukum-perdata-dan-sengketa',
                'author' => 'Maman Supriatna',
                'publisher' => 'Penerbit Raja Grafindo',
                'publication_year' => 2019,
                'isbn' => '978-602-234-789-0',
                'category' => 'Hukum',
                'description' => 'Penafsilan tentang hukum perdata, sengketa tanah, dan prosedur pengadilan civil di Indonesia.',
                'cover_image' => 'book-7.jpg',
                'stock' => 10,
            ],
            [
                'title' => 'Keuangan Perusahaan',
                'slug' => 'keuangan-perusahaan',
                'author' => 'Michael Jensen',
                'publisher' => 'PT Elex Media Komputindo',
                'publication_year' => 2021,
                'isbn' => '978-602-567-234-5',
                'category' => 'Bisnis',
                'description' => 'Pengenalan konsep keuangan perusahaan, perencanaan keuangan, dan analisis laporan keuangan.',
                'cover_image' => 'book-8.jpg',
                'stock' => 25,
            ],
            [
                'title' => 'Anatomi Manusia',
                'slug' => 'anatomi-manusia',
                'author' => 'Dr. Sarah Chen',
                'publisher' => 'Penerbit Gramedia',
                'publication_year' => 2018,
                'isbn' => '978-602-345-456-7',
                'category' => 'Kesehatan',
                'description' => 'Atlas ilustratif anatomi manusia dengan ilustrasi detail dan penjelasan sistem organ.',
                'cover_image' => 'book-9.jpg',
                'stock' => 35,
            ],
            [
                'title' => 'Sejarah Kebudayaan Indonesia',
                'slug' => 'sejarah-kebudayaan-indonesia',
                'author' => 'A. Boedijah',
                'publisher' => 'Penerbit Raja Grafindo',
                'publication_year' => 2022,
                'isbn' => '978-602-111-222-3',
                'category' => 'Budaya',
                'description' => 'Kajian komprehensif tentang warisan budaya bangsa Indonesia dari zamannya hingga modern.',
                'cover_image' => 'book-10.jpg',
                'stock' => 18,
            ],
            [
                'title' => 'Pendidikan Karakter Anak',
                'slug' => 'pendidikan-karakter-anak',
                'author' => 'Dra. Siti Aisyah',
                'publisher' => 'PT Penerbit Andi',
                'publication_year' => 2023,
                'isbn' => '978-602-256-789-0',
                'category' => 'Pendidikan',
                'description' => 'Strategi pengembangan karakter anak di keluarga dan sekolah untuk membentuk pemilik akhlak mulia.',
                'cover_image' => 'book-11.jpg',
                'stock' => 20,
            ],
            [
                'title' => 'Komunikasi Antarbudaya',
                'slug' => 'komunikasi-antarbudaya',
                'author' => 'John Bowlby',
                'publisher' => 'Penerbit Informatika',
                'publication_year' => 2021,
                'isbn' => '978-602-999-888-9',
                'category' => 'Sosial Humaniora',
                'description' => 'Teori dan praktik komunikasi lintas budaya untuk pemahaman saling menghormati dan berkolaborasi.',
                'cover_image' => 'book-12.jpg',
                'stock' => 14,
            ],
        ];

        foreach ($books as $book) {
            // Check if book with same ISBN exists
            if (!Book::where('isbn', $book['isbn'])->exists()) {
                Book::create($book);
            }
        }
    }
}