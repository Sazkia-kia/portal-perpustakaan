<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Announcement;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $announcements = [
            [
                'title' => 'Jadwal Operasional Baru',
                'content' => 'Perpustakaan Cendekia mengoperasikan dengan jadwal baru mulai bulan ini. Ruang baca terbuka setiap hari Senin - Jumat pukul 08.00 - 22.00, dan Sabtu - Minggu pukul 09.00 - 17.00.',
                'image' => 'announcement-1.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Peringatan Hari Buku Nasional',
                'content' => 'Sebagai bagian dari memperingati Hari Buku Nasional (17 November), perpustakaan menyelenggarakan berbagai acara khusus termasuk lomba membaca, diskusi buku, dan pengajuan buku gratis untuk mahasiswa.',
                'image' => 'announcement-2.jpg',
                'is_active' => true,
            ],
            [
                'title' => 'Update Sistem Online',
                'content' => 'Sistem katalog online perpustakaan akan dilaksanakan pemeliharaan rutin pada hari Minggu, 15 Desember 2024, pukul 00.00 - 06.00 WIB. selama masa pemeliharaan, akses online akan tersedia tetapi mungkin ada gangguan singkat.',
                'image' => 'announcement-3.jpg',
                'is_active' => true,
            ],
        ];

        foreach ($announcements as $item) {
            // Check if announcement with same title exists
            if (!Announcement::where('title', $item['title'])->exists()) {
                Announcement::create($item);
            }
        }
    }
}