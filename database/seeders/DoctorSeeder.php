<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $doctors = [
            ['doctor_code' => 'DR001', 'name' => 'dr. Andi Pratama, Sp.PD',  'specialization' => 'Penyakit Dalam', 'phone' => '081234567801', 'is_active' => true],
            ['doctor_code' => 'DR002', 'name' => 'dr. Siti Rahma, Sp.A',     'specialization' => 'Anak',           'phone' => '081234567802', 'is_active' => true],
            ['doctor_code' => 'DR003', 'name' => 'dr. Budi Santoso, Sp.B',   'specialization' => 'Bedah',          'phone' => '081234567803', 'is_active' => true],
            ['doctor_code' => 'DR004', 'name' => 'dr. Lina Wijaya, Sp.OG',   'specialization' => 'Kandungan',      'phone' => null,           'is_active' => true],
            ['doctor_code' => 'DR005', 'name' => 'dr. Hendra Kusuma, Sp.M',  'specialization' => 'Mata',           'phone' => '081234567805', 'is_active' => false],
            ['doctor_code' => 'DR006', 'name' => 'dr. Maya Putri, Sp.KK',    'specialization' => 'Kulit dan Kelamin', 'phone' => '081234567806', 'is_active' => true],
            ['doctor_code' => 'DR007', 'name' => 'dr. Rizky Hidayat, Sp.THT','specialization' => 'THT',            'phone' => null,           'is_active' => false],
            ['doctor_code' => 'DR008', 'name' => 'dr. Dewi Lestari',         'specialization' => 'Umum',           'phone' => '081234567808', 'is_active' => true],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }

    }
}
