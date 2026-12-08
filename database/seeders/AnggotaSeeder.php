<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Dpk;
use App\Models\RiwayatKaderisasi;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $dpkMap = Dpk::query()->pluck('id', 'slug');

        $items = [
            [
                'no_kta' => 'KTA-GMNI-001',
                'barcode' => 'GMNI-001',
                'nama' => 'Rizky Maulana',
                'dpk_slug' => 'dpk-gmni-ummi-sukabumi',
                'alamat' => 'Kota Sukabumi',
                'no_hp' => '081200000001',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'UMMI Sukabumi',
                'jurusan' => 'Administrasi Publik',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Ketua DPC',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-002',
                'barcode' => 'GMNI-002',
                'nama' => 'Siti Nurhaliza',
                'dpk_slug' => 'dpk-gmni-uika-sukabumi',
                'alamat' => 'Kabupaten Sukabumi',
                'no_hp' => '081200000002',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'UIKA Sukabumi',
                'jurusan' => 'Hukum',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Sekretaris DPC',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-003',
                'barcode' => 'GMNI-003',
                'nama' => 'Dimas Pratama',
                'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000003',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'STIE PGRI Sukabumi',
                'jurusan' => 'Manajemen',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Bendahara DPC',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-004',
                'barcode' => 'GMNI-004',
                'nama' => 'Aulia Rahman',
                'dpk_slug' => 'dpk-gmni-ummi-sukabumi',
                'alamat' => 'Kota Sukabumi',
                'no_hp' => '081200000004',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'UMMI Sukabumi',
                'jurusan' => 'Teknik Informatika',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Ketua Komisariat',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-005',
                'barcode' => 'GMNI-005',
                'nama' => 'Nanda Putri',
                'dpk_slug' => 'dpk-gmni-unu-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000005',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'UNU Sukabumi',
                'jurusan' => 'Pendidikan Bahasa',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Koordinator Kaderisasi',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-006',
                'barcode' => 'GMNI-006',
                'nama' => 'Fajar Hidayat',
                'dpk_slug' => 'dpk-gmni-smi-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000006',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'SMI Sukabumi',
                'jurusan' => 'Ilmu Komunikasi',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Wakil Ketua DPC',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-007',
                'barcode' => 'GMNI-007',
                'nama' => 'Rina Wulandari',
                'dpk_slug' => 'dpk-gmni-al-azhar-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000007',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'Al-Azhar Sukabumi',
                'jurusan' => 'Akuntansi',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Sekretaris Komisariat',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-008',
                'barcode' => 'GMNI-008',
                'nama' => 'Rendika Febrian',
                'dpk_slug' => 'dpk-gmni-nusa-putra',
                'alamat' => 'Sukabumi',
                'no_hp' => '081573304743',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'Nusa Putra',
                'jurusan' => 'Teknik informatika',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Koordinator Aksi',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-009',
                'barcode' => 'GMNI-009',
                'nama' => 'Maya Sari',
                'dpk_slug' => 'dpk-gmni-politeknik-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000009',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'Politeknik Sukabumi',
                'jurusan' => 'Administrasi Bisnis',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Bendahara Komisariat',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-010',
                'barcode' => 'GMNI-010',
                'nama' => 'Ilham Fauzi',
                'dpk_slug' => 'dpk-gmni-ummi-sukabumi',
                'alamat' => 'Kota Sukabumi',
                'no_hp' => '081200000010',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'UMMI Sukabumi',
                'jurusan' => 'Hukum',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Ketua Biro Kajian',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-011',
                'barcode' => 'GMNI-011',
                'nama' => 'Dewi Lestari',
                'dpk_slug' => 'dpk-gmni-uika-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000011',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'UIKA Sukabumi',
                'jurusan' => 'Pendidikan Agama Islam',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Koordinator Perempuan',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-012',
                'barcode' => 'GMNI-012',
                'nama' => 'Bima Aditya',
                'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000012',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'STIE PGRI Sukabumi',
                'jurusan' => 'Akuntansi',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Koordinator Media',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-013',
                'barcode' => 'GMNI-013',
                'nama' => 'Hana Fitriani',
                'dpk_slug' => 'dpk-gmni-unu-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000013',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'UNU Sukabumi',
                'jurusan' => 'PGSD',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Staff Kaderisasi',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-014',
                'barcode' => 'GMNI-014',
                'nama' => 'Rendi Kurniawan',
                'dpk_slug' => 'dpk-gmni-smi-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000014',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'SMI Sukabumi',
                'jurusan' => 'Manajemen',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Koordinator Humas',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-015',
                'barcode' => 'GMNI-015',
                'nama' => 'Salsa Amelia',
                'dpk_slug' => 'dpk-gmni-al-azhar-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000015',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'Al-Azhar Sukabumi',
                'jurusan' => 'Hukum Ekonomi Syariah',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Staff Advokasi',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-016',
                'barcode' => 'GMNI-016',
                'nama' => 'Yusuf Ramadhan',
                'dpk_slug' => 'dpk-gmni-nusa-putra',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000016',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'Nusa Putra',
                'jurusan' => 'Teknik Sipil',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Koordinator Organisasi',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-017',
                'barcode' => 'GMNI-017',
                'nama' => 'Putri Anjani',
                'dpk_slug' => 'dpk-gmni-politeknik-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000017',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'Politeknik Sukabumi',
                'jurusan' => 'Teknik Komputer',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Staff Media',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-018',
                'barcode' => 'GMNI-018',
                'nama' => 'Arif Setiawan',
                'dpk_slug' => 'dpk-gmni-ummi-sukabumi',
                'alamat' => 'Kota Sukabumi',
                'no_hp' => '081200000018',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'UMMI Sukabumi',
                'jurusan' => 'Ekonomi Pembangunan',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Koordinator Riset',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-019',
                'barcode' => 'GMNI-019',
                'nama' => 'Lia Marlina',
                'dpk_slug' => 'dpk-gmni-uika-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000019',
                'jenis_kelamin' => 'Perempuan',
                'strata' => 'S1',
                'kampus' => 'UIKA Sukabumi',
                'jurusan' => 'Ilmu Hukum',
                'jenjang_kaderisasi' => 'Lakmud',
                'jabatan' => 'Sekretaris Biro',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                    ['jenjang' => 'Lakmud', 'tahun' => 2024, 'penyelenggara' => 'DPD GMNI Jawa Barat'],
                ],
            ],
            [
                'no_kta' => 'KTA-GMNI-020',
                'barcode' => 'GMNI-020',
                'nama' => 'Gilang Prakoso',
                'dpk_slug' => 'dpk-gmni-stie-pgri-sukabumi',
                'alamat' => 'Sukabumi',
                'no_hp' => '081200000020',
                'jenis_kelamin' => 'Laki-laki',
                'strata' => 'S1',
                'kampus' => 'STIE PGRI Sukabumi',
                'jurusan' => 'Manajemen',
                'jenjang_kaderisasi' => 'KPP',
                'jabatan' => 'Anggota',
                'status_keanggotaan' => 'aktif',
                'riwayat' => [
                    ['jenjang' => 'KPP', 'tahun' => 2022, 'penyelenggara' => 'DPC GMNI Sukabumi'],
                ],
            ],
        ];

        foreach ($items as $item) {
            $riwayat = $item['riwayat'];
            $dpkSlug = $item['dpk_slug'];
            unset($item['riwayat'], $item['dpk_slug']);
            $item['dpk_id'] = $dpkMap[$dpkSlug] ?? null;

            $anggota = Anggota::query()->updateOrCreate(
                ['no_kta' => $item['no_kta']],
                $item,
            );

            foreach ($riwayat as $r) {
                RiwayatKaderisasi::query()->updateOrCreate(
                    [
                        'anggota_id' => $anggota->id,
                        'jenjang' => $r['jenjang'],
                        'tahun' => $r['tahun'],
                    ],
                    [
                        'penyelenggara' => $r['penyelenggara'],
                        'keterangan' => 'Data contoh seeder.',
                    ],
                );
            }

            $this->attachMedia($anggota, 'avatar', public_path('images/struktural-pengurus.jpg'));
        }
    }

    private function attachMedia(Anggota $model, string $collection, string $path): void
    {
        try {
            if (! is_file($path) || $model->getFirstMedia($collection)) {
                return;
            }

            $model->addMedia($path)->preservingOriginal()->toMediaCollection($collection);
        } catch (\Throwable) {
            // Seeder tetap sukses meski lampiran media gagal.
        }
    }
}
