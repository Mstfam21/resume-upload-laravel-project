<?php

namespace Database\Seeders\Gender;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $genders = 
        [
            'male',
            'female',
        ];

        foreach ($genders as $gender) {
            DB::table('genders')->updateOrInsert(
                ['name' => $gender, 'created_at' => now(), 'updated_at' => now()]

            );
        }
    }
}
