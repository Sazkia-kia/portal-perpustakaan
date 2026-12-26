<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $news = [
            [
                'title' => 'Acara Buku Tandang Nasional 2024',
                'excerpt' => 'Perpustakaan Cendekia menghadiri acara buku tangan nasional di Jakarta.',
                'content' => 'Pada tanggal 15-17 November 2024, Perpustakaan Cendekia mewakili universitas di acara Buku Tandang Nasional 2024 di Jakarta International Expo. Kami memperkenalkan koleksi buku terbaru dan memperkenalkan layanan digital perpustakaan kepada ribuan pengunjung.',
                'image' => 'news-1.jpg',
                'author_id' => 1,
            ],
            [
                'title' => 'Workshop Literasi Digital',
                'excerpt' => 'Pelatihan penggunaan sumber daya digital bagi mahasiswa baru',
                'content' => 'Pada 20 Oktober 2024, perpustakaan menyelenggarakan workshop literasi digital untuk mahasiswa baru. Workshop ini membahas cara mengakses e-book, jurnal ilmiah online, dan menggunakan database akademik yang tersedia di portal perpustakaan.',
                'image' => 'news-2.jpg',
                'author_id' => 1,
            ],
            [
                'title' => 'Buka Sidang Donasi Buku',
                'excerpt' => 'Perpustakaan menerima donasi buku untuk memperkaya koleksi',
                'content' => 'Starting 1 November 2024, Perpustakaan Cendekia membuka program donasi buku untuk memperkaya koleksi kami. Masyarakat dapat menyumbang buku yang masih layak digunakan. Setiap donatur akan mendapatkan sertifikat penghargaan dan akses premium ke perpustakaan digital.',
                'image' => 'news-3.jpg',
                'author_id' => 1,
            ],
        ];

        foreach ($news as $item) {
            // Check if news with same title exists
            if (!News::where('title', $item['title'])->exists()) {
                News::create($item);
            }
        }
    }
}