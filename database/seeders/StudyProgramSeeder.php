<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\StudyProgram;

class StudyProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Only insert if not exists
        if (!StudyProgram::where('name', 'D3 Teknik Informatika')->exists()) {
            $programs = [
                [
                    'name' => 'D3 Teknik Informatika',
                    'code' => 'TK-33',
                    'description' => 'Program studi teknologi informasi yang fokus pada pengembangan sistem dan aplikasi komputer.',
                ],
                [
                    'name' => 'S1 Ilmu Komputer',
                    'code' => 'IK-34',
                    'description' => 'Program studi ilmu komputer yang menyediakan fondasi teoritis dan praktis dalam ilmu komputer.',
                ],
                [
                    'name' => 'S1 Sistem Informasi',
                    'code' => 'SI-35',
                    'description' => 'Program studi sistem informasi yang fokus pada pengelolaan informasi dalam organisasi.',
                ],
                [
                    'name' => 'S2 Manajemen',
                    'code' => 'MN-36',
                    'description' => 'Program studi manajemen tingkat lanjut untuk pengelolaan sumber daya manusia dan organisasi.',
                ],
            ];

            foreach ($programs as $program) {
                StudyProgram::create($program);
            }
        }
    }
}