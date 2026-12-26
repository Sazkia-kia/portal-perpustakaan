<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\InstitutionProfile;

class InstitutionProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if not exists
        if (!InstitutionProfile::where('email', 'perpustakian.cendekia@university.id')->exists()) {
            InstitutionProfile::create([
                'name' => 'Perpustakaan Cendekia',
                'address' => 'Jl. Cendekia No. 1, Kampus Utama, Kota Akademik 12345',
                'phone' => '+62 21 1234 5678',
                'email' => 'perpustakian.cendekia@university.id',
                'website' => 'https://perpustakaan.cendekia.university.id',
                'logo' => 'logo-cendekia.png',
                'description' => 'Perpustakaan Cendekia adalah perpustakaan akademik yang menyediakan berbagai sumber daya informasi untuk mendukung proses pembelajaran, penelitian, dan pengembangan sumber daya manusia mahasiswa dan dosen.',
            ]);
        }
    }
}