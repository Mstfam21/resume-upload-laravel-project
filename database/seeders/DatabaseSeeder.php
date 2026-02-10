<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\City\CitySeeder;
use Database\Seeders\EducationGroup\EducationGroupSeeder;
use Database\Seeders\EducationLevel\EducationLevelSeeder;
use Database\Seeders\EducationMajor\EducationMajorSeeder;
use Database\Seeders\Gender\GenderSeeder;
use Database\Seeders\LectureType\LectureTypeSeeder;
use Database\Seeders\PresenterType\PresenterTypeSeeder;
use Database\Seeders\TeachingLevel\TeachingLevelSeeder;
use Database\Seeders\UniversityType\UniversityTypeSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call(CitySeeder::class);
        $this->call(GenderSeeder::class);
        $this->call(UniversityTypeSeeder::class);
        $this->call(TeachingLevelSeeder::class);
        $this->call(PresenterTypeSeeder::class);
        $this->call(LectureTypeSeeder::class);
        $this->call(EducationMajorSeeder::class);
        $this->call(EducationLevelSeeder::class);
        $this->call(EducationGroupSeeder::class);
    }
}
