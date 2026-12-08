<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserRoleSeeder::class,
            KategoriSeeder::class,
            DpkSeeder::class,
            PengaturanSeeder::class,
            SosialMediaSeeder::class,
            AnggotaSeeder::class,
            StrukturalSeeder::class,
            BeritaSeeder::class,
            KaryaSeeder::class,
            AgendaSeeder::class,
            GaleriSeeder::class,
            MapsSeeder::class,
        ]);
    }
}
