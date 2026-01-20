<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PolyclinicsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $polyclinics = [
            ['name' => 'Poliklinik Umum', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Anak', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Kandungan', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Gigi', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Mata', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik THT', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Penyakit Dalam', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Poliklinik Bedah', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('polyclinics')->insert($polyclinics);
    }
}
