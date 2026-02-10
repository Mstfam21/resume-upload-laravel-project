<?php

namespace Database\Seeders\EducationMajor;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationMajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $majors = 
        [
            'computer-engineering',
            'architecture',
            'medical',
            'nursing',
            'dental'
        ];

        foreach ($majors as $major) {
            DB::table('education_majors')->updateOrInsert(
                ['name' => $major, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
