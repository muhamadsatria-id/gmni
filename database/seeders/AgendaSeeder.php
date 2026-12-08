<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Kategori;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AgendaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'Rapat Koordinasi DPC GMNI Sukabumi Raya', 'slug' => 'rapat-koordinasi-dpc-gmni-sukabumi-raya', 'deskripsi' => 'Rapat koordinasi pengurus untuk evaluasi program bulanan.', 'kategori_slug' => 'rapat-kerja', 'tanggal_mulai' => '2026-06-10 18:30:00', 'tanggal_selesai' => '2026-06-10 21:00:00', 'alamat' => 'Sekretariat DPC GMNI Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Diskusi Publik: Pendidikan untuk Rakyat Marhaen', 'slug' => 'diskusi-publik-pendidikan-untuk-rakyat-marhaen', 'deskripsi' => 'Diskusi terbuka bersama mahasiswa dan masyarakat.', 'kategori_slug' => 'diskusi-publik', 'tanggal_mulai' => '2026-06-18 09:00:00', 'tanggal_selesai' => '2026-06-18 12:00:00', 'alamat' => 'Aula Kampus UMMI', 'status' => 'terjadwal'],
            ['nama' => 'Aksi Advokasi Kesejahteraan Buruh', 'slug' => 'aksi-advokasi-kesejahteraan-buruh', 'deskripsi' => 'Aksi penyampaian aspirasi kesejahteraan buruh dan pekerja informal.', 'kategori_slug' => 'aksi-advokasi', 'tanggal_mulai' => '2026-05-20 08:00:00', 'tanggal_selesai' => '2026-05-20 11:00:00', 'alamat' => 'Alun-alun Kota Sukabumi', 'status' => 'selesai'],
            ['nama' => 'Pendidikan Kaderisasi Tingkat Dasar', 'slug' => 'pendidikan-kaderisasi-tingkat-dasar', 'deskripsi' => 'Pendidikan kaderisasi tingkat dasar untuk calon anggota baru.', 'kategori_slug' => 'kaderisasi-agenda', 'tanggal_mulai' => '2026-07-05 08:00:00', 'tanggal_selesai' => '2026-07-07 17:00:00', 'alamat' => 'Gedung Serbaguna Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Rapat Kerja Komisariat Se-Sukabumi Raya', 'slug' => 'rapat-kerja-komisariat-se-sukabumi-raya', 'deskripsi' => 'Penyusunan program kerja komisariat satu semester.', 'kategori_slug' => 'rapat-kerja', 'tanggal_mulai' => '2026-06-25 09:00:00', 'tanggal_selesai' => '2026-06-25 15:00:00', 'alamat' => 'Sekretariat Bersama', 'status' => 'terjadwal'],
            ['nama' => 'Bakti Sosial Kader GMNI', 'slug' => 'bakti-sosial-kader-gmni', 'deskripsi' => 'Kegiatan bakti sosial dan pengabdian masyarakat pesisir.', 'kategori_slug' => 'kerja-sosial', 'tanggal_mulai' => '2026-07-12 07:30:00', 'tanggal_selesai' => '2026-07-12 12:00:00', 'alamat' => 'Desa Ciemas, Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Kajian Rutin Marhaenisme', 'slug' => 'kajian-rutin-marhaenisme', 'deskripsi' => 'Kajian rutin ideologi Marhaenisme untuk kader.', 'kategori_slug' => 'diskusi-publik', 'tanggal_mulai' => '2026-06-14 19:00:00', 'tanggal_selesai' => '2026-06-14 21:00:00', 'alamat' => 'Sekretariat DPC GMNI Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Audiensi Kebijakan Pendidikan Daerah', 'slug' => 'audiensi-kebijakan-pendidikan-daerah', 'deskripsi' => 'Audiensi terkait isu pendidikan dan kesejahteraan mahasiswa.', 'kategori_slug' => 'aksi-advokasi', 'tanggal_mulai' => '2026-07-20 10:00:00', 'tanggal_selesai' => '2026-07-20 12:00:00', 'alamat' => 'DPRD Kabupaten Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Pelatihan Penulisan Opini Kader', 'slug' => 'pelatihan-penulisan-opini-kader', 'deskripsi' => 'Pelatihan menulis opini dan rilis gerakan.', 'kategori_slug' => 'kaderisasi-agenda', 'tanggal_mulai' => '2026-06-28 13:00:00', 'tanggal_selesai' => '2026-06-28 16:00:00', 'alamat' => 'Kampus UIKA Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Konsolidasi Akbar Kader', 'slug' => 'konsolidasi-akbar-kader', 'deskripsi' => 'Konsolidasi akbar kader GMNI se-Sukabumi Raya.', 'kategori_slug' => 'rapat-kerja', 'tanggal_mulai' => '2026-08-01 08:00:00', 'tanggal_selesai' => '2026-08-01 16:00:00', 'alamat' => 'Lapangan Merdeka Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Diskusi Publik: Ekonomi Kerakyatan', 'slug' => 'diskusi-publik-ekonomi-kerakyatan', 'deskripsi' => 'Diskusi ekonomi kerakyatan dan UMKM lokal.', 'kategori_slug' => 'diskusi-publik', 'tanggal_mulai' => '2026-07-30 09:00:00', 'tanggal_selesai' => '2026-07-30 12:00:00', 'alamat' => 'Aula STIE PGRI Sukabumi', 'status' => 'terjadwal'],
            ['nama' => 'Aksi Hari Buruh Internasional', 'slug' => 'aksi-hari-buruh-internasional', 'deskripsi' => 'Aksi memperingati Hari Buruh Internasional.', 'kategori_slug' => 'aksi-advokasi', 'tanggal_mulai' => '2026-05-01 08:00:00', 'tanggal_selesai' => '2026-05-01 12:00:00', 'alamat' => 'Alun-alun Kota Sukabumi', 'status' => 'selesai'],
            ['nama' => 'Safari Komisariat dan Rekrutmen Anggota', 'slug' => 'safari-komisariat-dan-rekrutmen-anggota', 'deskripsi' => 'Safari komisariat untuk penguatan organisasi dan rekrutmen.', 'kategori_slug' => 'kaderisasi-agenda', 'tanggal_mulai' => '2026-08-10 09:00:00', 'tanggal_selesai' => '2026-08-10 15:00:00', 'alamat' => 'Kampus Nusa Putra', 'status' => 'terjadwal'],
            ['nama' => 'Kerja Bakti Sekretariat DPC', 'slug' => 'kerja-bakti-sekretariat-dpc', 'deskripsi' => 'Kerja bakti membersihkan dan menata sekretariat DPC.', 'kategori_slug' => 'kerja-sosial', 'tanggal_mulai' => '2026-06-07 08:00:00', 'tanggal_selesai' => '2026-06-07 11:00:00', 'alamat' => 'Sekretariat DPC GMNI Sukabumi', 'status' => 'selesai'],
            ['nama' => 'Rapat Evaluasi Program Tengah Tahun', 'slug' => 'rapat-evaluasi-program-tengah-tahun', 'deskripsi' => 'Evaluasi capaian program kerja tengah tahun organisasi.', 'kategori_slug' => 'rapat-kerja', 'tanggal_mulai' => '2026-07-15 18:30:00', 'tanggal_selesai' => '2026-07-15 21:30:00', 'alamat' => 'Sekretariat DPC GMNI Sukabumi', 'status' => 'terjadwal'],
        ];

        foreach ($items as $item) {
            $kategoriId = Kategori::query()->where('slug', $item['kategori_slug'])->where('tipe', 'agenda')->value('id');

            Agenda::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'kategori_id' => $kategoriId,
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'alamat' => $item['alamat'],
                    'tanggal_mulai' => $item['tanggal_mulai'],
                    'tanggal_selesai' => $item['tanggal_selesai'],
                    'status' => $item['status'],
                ],
            );
        }
    }
}
