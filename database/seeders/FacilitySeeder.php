<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Facility;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if not exists
        if (!Facility::where('name', 'Ruang Baca')->exists()) {
            $facilities = [
                [
                    'name' => 'Ruang Baca',
                    'description' => 'Ruang baca nyaman dengan pencahayaan alami dan koneksi Wi-Fi.',
                ],
                [
                    'name' => 'Komputer Lab',
                    'description' => 'Laboratorium komputer untuk akses database digital dan penelitian.',
                ],
                [
                    'name' => 'Koleksi Digital',
                    'description' => 'Akses e-book dan jurnal ilmiah online 24/7.',
                ],
                [
                    'name' => 'Cafe Buku',
                    'description' => 'Tempat santai membaca dengan minuman ringan.',
                ],
            ];

            foreach ($facilities as $facility) {
                Facility::create($facility);
            }
        }
    }
}