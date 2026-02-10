<?php

namespace Database\Seeders\TeachingLevel;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeachingLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $levels = 
        [
            'pre-schol',
            'middle-school',
            'high-school',
            'college',
            'bachlorer',
            'master',
            'phd',
        ];

        foreach ($levels as $level) {
            DB::table('teaching_levels')->updateOrInsert(
                ['name' => $level, 'created_at' => now(), 'updated_at' => now()]

            );
        }
    }
}
