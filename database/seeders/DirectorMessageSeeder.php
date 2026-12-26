<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DirectorMessage;

class DirectorMessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if not exists
        if (!DirectorMessage::where('title', 'Sambutan Perdana')->exists()) {
            DirectorMessage::create([
                'title' => 'Sambutan Perdana',
                'message' => 'Buku adalah jembatan antara masa lalu dan masa depan, antara ilmu dan kebijaksanaan. Selamat datang di Perpustakaan Cendekia. Kami berkomitmen untuk menyediakan sumber daya terbaik dan fasilitas yang nyaman untuk seluruh mahasiswa dan dosen. Bersama kita, ilmu pengetahuan menjadi lebih terjangkau dan inspiratif untuk semua.',
                'image' => 'director-1.jpg',
            ]);
        }
    }
}