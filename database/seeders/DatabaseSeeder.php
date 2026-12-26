<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\AdminSeeder;
use Database\Seeders\BookSeeder;
use Database\Seeders\NewsSeeder;
use Database\Seeders\AnnouncementSeeder;
use Database\Seeders\InstitutionProfileSeeder;
use Database\Seeders\DirectorMessageSeeder;
use Database\Seeders\VisionMissionSeeder;
use Database\Seeders\StudyProgramSeeder;
use Database\Seeders\FacilitySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed admin account
        $this->call([
            AdminSeeder::class,
            BookSeeder::class,
            NewsSeeder::class,
            AnnouncementSeeder::class,
            InstitutionProfileSeeder::class,
            DirectorMessageSeeder::class,
            VisionMissionSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
        ]);
    }
}