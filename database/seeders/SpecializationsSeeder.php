<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SpecializationsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $specializations = [
            ['name' => 'Dokter Umum', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Anak', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Kandungan', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Gigi', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Mata', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter THT', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Penyakit Dalam', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dokter Bedah', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('specializations')->insert($specializations);
    }
}
