<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Pemilik SPIC_54',
                'email' => 'pemilik@spic54.test',
                'role' => 'pemilik',
            ],
            [
                'name' => 'Pengawas SPIC_54',
                'email' => 'pengawas@spic54.test',
                'role' => 'pengawas',
            ],
            [
                'name' => 'Karyawan SPIC_54',
                'email' => 'karyawan@spic54.test',
                'role' => 'karyawan',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password123'),
                    'role' => $account['role'],
                    'is_active' => true,
                ]
            );
        }
    }
}