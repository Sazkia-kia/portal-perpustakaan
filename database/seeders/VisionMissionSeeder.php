<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VisionMission;

class VisionMissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if not exists
        if (!VisionMission::where('vision', 'Menjadi perpustakaan terkemuka')->exists()) {
            VisionMission::create([
                'vision' => 'Menjadi perpustakaan terkemuka yang menyediakan akses ilmu yang egaliter, berkualitas, dan mendukung penelitian ilmiah.',
                'mission' => '1. Mengumpulkan dan mengorganisir koleksi buku yang komprehensif.\n2. Memfasilitasi akses terhadap sumber daya informasi.\n3. Mendorong literasi dan budaya membaca di kalangan mahasiswa.',
            ]);
        }
    }
}