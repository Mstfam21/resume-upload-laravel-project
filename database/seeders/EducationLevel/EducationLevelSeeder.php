<?php

namespace Database\Seeders\EducationLevel;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $levels = 
        [
            'pre-school',
            'middle-school',
            'high-school',
            'college',
            'bachlorer',
            'master',
            'phd',
        ];

        foreach ($levels as $level) {
            DB::table('education_levels')->updateOrInsert(
                ['name' => $level, 'created_at' => now(), 'updated_at' => now()]);
        }
    }
}
