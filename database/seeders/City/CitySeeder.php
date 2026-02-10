<?php

namespace Database\Seeders\City;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $cities = 
        [
            'tehran',
            'mashad',
            'birjand',
            'gheenat',
            'tabas',
            'ferdows',
            'sarayan',
            'nehbandan',
            'boshroye',
            'karaj',
            'zahedan',
            'isfehan'
        ];

        foreach ($cities as $city) {
            DB::table('cities')->updateOrInsert(
                ['name' => $city, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
