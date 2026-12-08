<?php

namespace Database\Seeders;

use App\Models\Dpk;
use App\Models\Maps;
use Illuminate\Database\Seeder;

class MapsSeeder extends Seeder
{
    public function run(): void
    {
        $dpkMap = Dpk::query()->pluck('id', 'slug');

        $items = [
            ['nama' => 'Sekretariat DPC GMNI Sukabumi', 'dpk_slug' => null, 'alamat' => 'Sukabumi, Jawa Barat', 'lat' => -6.9277000, 'lng' => 106.9300000, 'deskripsi' => 'Sekretariat DPC GMNI Sukabumi Raya.', 'is_active' => true],
            ['nama' => 'Komisariat UMMI', 'dpk_slug' => 'dpk-gmni-ummi-sukabumi', 'alamat' => 'UMMI Sukabumi, Jawa Barat', 'lat' => -6.9185000, 'lng' => 106.9312000, 'deskripsi' => 'Titik Komisariat GMNI UMMI Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat UIKA Sukabumi', 'dpk_slug' => 'dpk-gmni-uika-sukabumi', 'alamat' => 'UIKA Sukabumi, Jawa Barat', 'lat' => -6.9200000, 'lng' => 106.9400000, 'deskripsi' => 'Titik Komisariat GMNI UIKA Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat STIE PGRI Sukabumi', 'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi', 'alamat' => 'STIE PGRI Sukabumi, Jawa Barat', 'lat' => -6.9250000, 'lng' => 106.9250000, 'deskripsi' => 'Titik Komisariat GMNI STIE PGRI Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat UNU Sukabumi', 'dpk_slug' => 'dpk-gmni-unu-sukabumi', 'alamat' => 'UNU Sukabumi, Jawa Barat', 'lat' => -6.9350000, 'lng' => 106.9150000, 'deskripsi' => 'Titik Komisariat GMNI UNU Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat SMI Sukabumi', 'dpk_slug' => 'dpk-gmni-smi-sukabumi', 'alamat' => 'SMI Sukabumi, Jawa Barat', 'lat' => -6.9400000, 'lng' => 106.9350000, 'deskripsi' => 'Titik Komisariat GMNI SMI Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat Al-Azhar Sukabumi', 'dpk_slug' => 'dpk-gmni-al-azhar-sukabumi', 'alamat' => 'Al-Azhar Sukabumi, Jawa Barat', 'lat' => -6.9150000, 'lng' => 106.9450000, 'deskripsi' => 'Titik Komisariat GMNI Al-Azhar Sukabumi.', 'is_active' => true],
            ['nama' => 'Komisariat Nusa Putra', 'dpk_slug' => 'dpk-gmni-nusa-putra', 'alamat' => 'Nusa Putra, Sukabumi, Jawa Barat', 'lat' => -6.9050000, 'lng' => 106.8750000, 'deskripsi' => 'Titik Komisariat GMNI Nusa Putra.', 'is_active' => true],
            ['nama' => 'Komisariat Politeknik Sukabumi', 'dpk_slug' => 'dpk-gmni-politeknik-sukabumi', 'alamat' => 'Politeknik Sukabumi, Jawa Barat', 'lat' => -6.9100000, 'lng' => 106.9200000, 'deskripsi' => 'Titik Komisariat GMNI Politeknik Sukabumi.', 'is_active' => true],
            ['nama' => 'Titik Aksi Alun-alun Sukabumi', 'dpk_slug' => null, 'alamat' => 'Alun-alun Kota Sukabumi, Jawa Barat', 'lat' => -6.9210000, 'lng' => 106.9270000, 'deskripsi' => 'Titik kegiatan aksi publik GMNI di Alun-alun Sukabumi.', 'is_active' => true],
        ];

        foreach ($items as $item) {
            $dpkId = $item['dpk_slug'] ? ($dpkMap[$item['dpk_slug']] ?? null) : null;

            Maps::query()->updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'dpk_id' => $dpkId,
                    'alamat' => $item['alamat'],
                    'lat' => $item['lat'],
                    'lng' => $item['lng'],
                    'deskripsi' => $item['deskripsi'],
                    'is_active' => $item['is_active'],
                ],
            );
        }
    }
}
