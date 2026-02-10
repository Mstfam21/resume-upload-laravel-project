<?php

namespace Database\Seeders\LectureType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LectureTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $types = 
        [
            'compilation',
            'translation',
        ];

        foreach ($types as $type) {
            DB::table('lecture_types')->updateOrInsert(
                ['name' => $type, 'created_at' => now(), 'updated_at' => now()]

            );
        }
    }
}
