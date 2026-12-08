<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Password awal untuk seluruh akun contoh.
     */
    private const PASSWORD = 'password';

    /**
     * Seed akun contoh untuk setiap role panel.
     */
    public function run(): void
    {
        $accounts = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@gmni.test',
                'role' => 'superadmin',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@gmni.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Anggota',
                'email' => 'anggota@gmni.test',
                'role' => 'anggota',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make(self::PASSWORD),
                    'role' => $account['role'],
                    'is_active' => true,
                ],
            );
        }
    }
}
