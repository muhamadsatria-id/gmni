<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Dpk;
use App\Models\Struktural;
use Illuminate\Database\Seeder;

class StrukturalSeeder extends Seeder
{
    public function run(): void
    {
        $dpkMap = Dpk::query()->pluck('id', 'slug');
        $anggotaMap = Anggota::query()->pluck('id', 'nama');

        $items = [
            // DPC
            ['nama' => 'Rizky Maulana', 'jabatan' => 'Ketua DPC', 'tingkat' => 'dpc', 'urutan' => 1, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Fajar Hidayat', 'jabatan' => 'Wakil Ketua DPC', 'tingkat' => 'dpc', 'urutan' => 2, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Siti Nurhaliza', 'jabatan' => 'Sekretaris DPC', 'tingkat' => 'dpc', 'urutan' => 3, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Lia Marlina', 'jabatan' => 'Wakil Sekretaris DPC', 'tingkat' => 'dpc', 'urutan' => 4, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Dimas Pratama', 'jabatan' => 'Bendahara DPC', 'tingkat' => 'dpc', 'urutan' => 5, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Yusuf Ramadhan', 'jabatan' => 'Koordinator Bidang Organisasi', 'tingkat' => 'dpc', 'urutan' => 6, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Nanda Putri', 'jabatan' => 'Koordinator Bidang Kaderisasi', 'tingkat' => 'dpc', 'urutan' => 7, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Agus Saputra', 'jabatan' => 'Koordinator Bidang PAW', 'tingkat' => 'dpc', 'urutan' => 8, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Bima Aditya', 'jabatan' => 'Koordinator Bidang Komunikasi', 'tingkat' => 'dpc', 'urutan' => 9, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Rendi Kurniawan', 'jabatan' => 'Koordinator Bidang Hubungan Eksternal', 'tingkat' => 'dpc', 'urutan' => 10, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Dewi Lestari', 'jabatan' => 'Staff Bidang Organisasi', 'tingkat' => 'dpc', 'urutan' => 11, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Hana Fitriani', 'jabatan' => 'Staff Bidang Kaderisasi', 'tingkat' => 'dpc', 'urutan' => 12, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Putri Anjani', 'jabatan' => 'Staff Bidang Komunikasi', 'tingkat' => 'dpc', 'urutan' => 13, 'dpk_slug' => null, 'periode' => '2024-2027'],
            ['nama' => 'Salsa Amelia', 'jabatan' => 'Staff Bidang PAW', 'tingkat' => 'dpc', 'urutan' => 14, 'dpk_slug' => null, 'periode' => '2024-2027'],
            // Komisariat / DPK
            ['nama' => 'Aulia Rahman', 'jabatan' => 'Ketua Komisariat UMMI', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-ummi-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Arif Setiawan', 'jabatan' => 'Sekretaris Komisariat UMMI', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-ummi-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Rina Wulandari', 'jabatan' => 'Ketua Komisariat UIKA', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-uika-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Lia Marlina', 'jabatan' => 'Sekretaris Komisariat UIKA', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-uika-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Dimas Pratama', 'jabatan' => 'Ketua Komisariat STIE PGRI', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Gilang Prakoso', 'jabatan' => 'Sekretaris Komisariat STIE PGRI', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Nanda Putri', 'jabatan' => 'Ketua Komisariat UNU', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-unu-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Hana Fitriani', 'jabatan' => 'Sekretaris Komisariat UNU', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-unu-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Rendi Kurniawan', 'jabatan' => 'Ketua Komisariat SMI', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-smi-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Maya Sari', 'jabatan' => 'Sekretaris Komisariat SMI', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-smi-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Rina Wulandari', 'jabatan' => 'Ketua Komisariat Al-Azhar', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-al-azhar-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Salsa Amelia', 'jabatan' => 'Sekretaris Komisariat Al-Azhar', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-al-azhar-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Agus Saputra', 'jabatan' => 'Ketua Komisariat Nusa Putra', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-nusa-putra', 'periode' => '2024-2027'],
            ['nama' => 'Yusuf Ramadhan', 'jabatan' => 'Sekretaris Komisariat Nusa Putra', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-nusa-putra', 'periode' => '2024-2027'],
            ['nama' => 'Maya Sari', 'jabatan' => 'Ketua Komisariat Politeknik', 'tingkat' => 'dpk', 'urutan' => 1, 'dpk_slug' => 'dpk-gmni-politeknik-sukabumi', 'periode' => '2024-2027'],
            ['nama' => 'Putri Anjani', 'jabatan' => 'Sekretaris Komisariat Politeknik', 'tingkat' => 'dpk', 'urutan' => 2, 'dpk_slug' => 'dpk-gmni-politeknik-sukabumi', 'periode' => '2024-2027'],
        ];

        foreach ($items as $item) {
            $anggotaId = $anggotaMap[$item['nama']] ?? null;
            $dpkId = $item['dpk_slug'] ? ($dpkMap[$item['dpk_slug']] ?? null) : null;

            Struktural::query()->updateOrCreate(
                [
                    'anggota_id' => $anggotaId,
                    'jabatan' => $item['jabatan'],
                    'periode' => $item['periode'],
                ],
                [
                    'dpk_id' => $dpkId,
                    'tingkat' => $item['tingkat'],
                    'urutan' => $item['urutan'],
                ],
            );
        }
    }
}
