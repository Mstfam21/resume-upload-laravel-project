<?php

namespace Database\Seeders\PresenterType;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PresenterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $types = 
        [
            'behzisty',
            'amoozesh-va-parvaresh',
            'university',
            'sara-e-mahale'
        ];

        foreach ($types as $type) {
            DB::table('presenter_types')->updateOrInsert(
                ['name' => $type, 'created_at' => now(), 'updated_at' => now()]

            );
        }
    }
}