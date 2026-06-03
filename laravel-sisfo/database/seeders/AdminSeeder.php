<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sisfo.com',
            'password' => Hash::make('12345678'),
            'level' => json_encode(['ADMIN']),
            'status' => 'ACTIVE',
        ]);

        $this->command->info('User Admin berhasil ditambahkan');
    }
}