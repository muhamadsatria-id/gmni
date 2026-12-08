<?php

namespace Database\Seeders;

use App\Models\Dpk;
use Illuminate\Database\Seeder;

class DpkSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'DPK GMNI UMMI Sukabumi', 'slug' => 'dpk-gmni-ummi-sukabumi', 'alamat' => 'Kota Sukabumi, Jawa Barat', 'kontak' => 'dpk.ummi@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI UIKA Sukabumi', 'slug' => 'dpk-gmni-uika-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.uika@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI STIE PGRI Sukabumi', 'slug' => 'dpk-gmni-stie-pgri-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.stiepgri@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI UNU Sukabumi', 'slug' => 'dpk-gmni-unu-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.unu@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI SMI Sukabumi', 'slug' => 'dpk-gmni-smi-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.smi@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI Al-Azhar Sukabumi', 'slug' => 'dpk-gmni-al-azhar-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.alazhar@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI Nusa Putra', 'slug' => 'dpk-gmni-nusa-putra', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.nusaputra@gmni-sukabumi.or.id', 'is_active' => true],
            ['nama' => 'DPK GMNI Politeknik Sukabumi', 'slug' => 'dpk-gmni-politeknik-sukabumi', 'alamat' => 'Sukabumi, Jawa Barat', 'kontak' => 'dpk.poltek@gmni-sukabumi.or.id', 'is_active' => true],
        ];

        foreach ($items as $item) {
            Dpk::query()->updateOrCreate(['slug' => $item['slug']], $item);
        }
    }
}
