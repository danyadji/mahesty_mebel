<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed akun admin dengan role RBAC baru.
     */
    public function run(): void
    {
        // Admin Keuangan
        User::updateOrCreate(
            ['email' => 'admin_keuangan@gmail.com'],
            [
                'name'              => 'Admin Keuangan',
                'address'           => 'Jl. Raya No. 1, Jakarta',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'role'              => 'admin_keuangan',
            ]
        );

        // Admin Pemasaran
        User::updateOrCreate(
            ['email' => 'admin_pemasaran@gmail.com'],
            [
                'name'              => 'Admin Pemasaran',
                'address'           => 'Jl. Mebel Raya No. 5, Jepara',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'role'              => 'admin_pemasaran',
            ]
        );
    }
}
