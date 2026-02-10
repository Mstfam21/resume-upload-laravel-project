<?php

namespace Database\Seeders\EducationGroup;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $types = 
        [
            'science',
            'mathmatics',
        ];

        foreach ($types as $type) {
            DB::table('education_groups')->updateOrInsert(
                ['name' => $type, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
