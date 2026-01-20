<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DoctorsSeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        $doctors = [
            [
                'name' => 'Dr. Andi Pratama',
                'sip' => 'SIP001',
                'phone' => '081234567890',
                'email' => 'andi.pratama@example.com',
                'gender' => 'Laki-laki',
                'birth_date' => '1980-05-12',
                'address' => 'Jl. Merpati No.10, Jakarta',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Siti Aminah',
                'sip' => 'SIP002',
                'phone' => '081298765432',
                'email' => 'siti.aminah@example.com',
                'gender' => 'Perempuan',
                'birth_date' => '1985-08-20',
                'address' => 'Jl. Melati No.5, Bandung',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Budi Santoso',
                'sip' => 'SIP003',
                'phone' => '08135551234',
                'email' => 'budi.santoso@example.com',
                'gender' => 'Laki-laki',
                'birth_date' => '1978-12-01',
                'address' => 'Jl. Kenanga No.3, Surabaya',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Rina Wulandari',
                'sip' => 'SIP004',
                'phone' => '08136667890',
                'email' => 'rina.wulandari@example.com',
                'gender' => 'Perempuan',
                'birth_date' => '1990-03-15',
                'address' => 'Jl. Dahlia No.12, Yogyakarta',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Dr. Agus Haryanto',
                'sip' => 'SIP005',
                'phone' => '08137771234',
                'email' => 'agus.haryanto@example.com',
                'gender' => 'Laki-laki',
                'birth_date' => '1982-07-30',
                'address' => 'Jl. Anggrek No.8, Semarang',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('doctors')->insert($doctors);
    }
}
