<?php

namespace Database\Seeders\UniversityType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UniversityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $types = 
        [
            'azad',
            'govern',
            'non-govern',
        ];

        foreach ($types as $type) {
            DB::table('university_types')->updateOrInsert(
                ['name' => $type, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
