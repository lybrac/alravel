<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'nim'        => '22010001',
                'nama'       => 'Ahmad Fauzi',
                'jurusan'    => 'Teknik Informatika',
                'email'      => 'ahmad.fauzi@example.com',
                'no_hp'      => '081234567890',
                'alamat'     => 'Jl. Merdeka No. 1, Jakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'        => '22010002',
                'nama'       => 'Siti Nurhaliza',
                'jurusan'    => 'Sistem Informasi',
                'email'      => 'siti.nurhaliza@example.com',
                'no_hp'      => '081234567891',
                'alamat'     => 'Jl. Sudirman No. 10, Bandung',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'        => '22010003',
                'nama'       => 'Budi Santoso',
                'jurusan'    => 'Teknik Komputer',
                'email'      => 'budi.santoso@example.com',
                'no_hp'      => '081234567892',
                'alamat'     => 'Jl. Diponegoro No. 5, Surabaya',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'        => '22010004',
                'nama'       => 'Dewi Lestari',
                'jurusan'    => 'Manajemen Informatika',
                'email'      => 'dewi.lestari@example.com',
                'no_hp'      => '081234567893',
                'alamat'     => 'Jl. Gajah Mada No. 15, Yogyakarta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'        => '22010005',
                'nama'       => 'Rudi Hermawan',
                'jurusan'    => 'Teknik Informatika',
                'email'      => 'rudi.hermawan@example.com',
                'no_hp'      => '081234567894',
                'alamat'     => 'Jl. Pahlawan No. 8, Semarang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
