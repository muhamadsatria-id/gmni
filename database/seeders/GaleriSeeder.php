<?php

namespace Database\Seeders;

use App\Models\Galeri;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['nama' => 'Konsolidasi Kader Awal Tahun', 'deskripsi' => 'Dokumentasi konsolidasi kader DPC GMNI Sukabumi Raya.', 'kategori_slug' => 'dokumentasi-kegiatan', 'tanggal_kegiatan' => '2026-05-10', 'agenda_slug' => 'rapat-koordinasi-dpc-gmni-sukabumi-raya'],
            ['nama' => 'Aksi Advokasi Kesejahteraan Buruh', 'deskripsi' => 'Dokumentasi aksi advokasi buruh dan rakyat kecil.', 'kategori_slug' => 'aksi-massa', 'tanggal_kegiatan' => '2026-05-20', 'agenda_slug' => 'aksi-advokasi-kesejahteraan-buruh'],
            ['nama' => 'Pendidikan Ideologi Marhaenisme', 'deskripsi' => 'Momen pendidikan ideologi bagi kader baru.', 'kategori_slug' => 'kaderisasi-galeri', 'tanggal_kegiatan' => '2026-04-28', 'agenda_slug' => 'pendidikan-kaderisasi-tingkat-dasar'],
            ['nama' => 'Diskusi Publik Pendidikan Rakyat', 'deskripsi' => 'Diskusi publik tentang akses pendidikan.', 'kategori_slug' => 'dokumentasi-kegiatan', 'tanggal_kegiatan' => '2026-04-15', 'agenda_slug' => 'diskusi-publik-pendidikan-untuk-rakyat-marhaen'],
            ['nama' => 'Bakti Sosial Pesisir Sukabumi', 'deskripsi' => 'Kegiatan bakti sosial kader di wilayah pesisir.', 'kategori_slug' => 'bakti-sosial', 'tanggal_kegiatan' => '2026-03-22', 'agenda_slug' => 'bakti-sosial-kader-gmni'],
            ['nama' => 'Rapat Kerja Komisariat', 'deskripsi' => 'Rapat kerja penyusunan program komisariat.', 'kategori_slug' => 'rapat-konsolidasi', 'tanggal_kegiatan' => '2026-03-10', 'agenda_slug' => 'rapat-kerja-komisariat-se-sukabumi-raya'],
            ['nama' => 'Pelatihan Menulis Opini', 'deskripsi' => 'Pelatihan menulis opini pergerakan bagi kader muda.', 'kategori_slug' => 'kaderisasi-galeri', 'tanggal_kegiatan' => '2026-02-28', 'agenda_slug' => 'pelatihan-penulisan-opini-kader'],
            ['nama' => 'Aksi Hari Buruh', 'deskripsi' => 'Dokumentasi aksi Hari Buruh Internasional.', 'kategori_slug' => 'aksi-massa', 'tanggal_kegiatan' => '2026-05-01', 'agenda_slug' => 'aksi-hari-buruh-internasional'],
            ['nama' => 'Kunjungan Komisariat Nusa Putra', 'deskripsi' => 'Silaturahmi dan konsolidasi komisariat kampus.', 'kategori_slug' => 'dokumentasi-kegiatan', 'tanggal_kegiatan' => '2026-02-14', 'agenda_slug' => 'safari-komisariat-dan-rekrutmen-anggota'],
            ['nama' => 'Rapat Evaluasi Bulanan', 'deskripsi' => 'Rapat evaluasi bulanan pengurus DPC.', 'kategori_slug' => 'rapat-konsolidasi', 'tanggal_kegiatan' => '2026-01-30', 'agenda_slug' => 'rapat-evaluasi-program-tengah-tahun'],
            ['nama' => 'Kajian Rutin Marhaenisme', 'deskripsi' => 'Kajian rutin ideologi dan gerakan.', 'kategori_slug' => 'dokumentasi-kegiatan', 'tanggal_kegiatan' => '2026-01-18', 'agenda_slug' => 'kajian-rutin-marhaenisme'],
            ['nama' => 'Pendidikan Kader Lanjutan', 'deskripsi' => 'Pendidikan kader lanjutan untuk pengurus komisariat.', 'kategori_slug' => 'kaderisasi-galeri', 'tanggal_kegiatan' => '2026-01-05', 'agenda_slug' => 'pendidikan-kaderisasi-tingkat-dasar'],
            ['nama' => 'Bakti Sosial Ramadhan', 'deskripsi' => 'Kegiatan bakti sosial kader pada bulan Ramadhan.', 'kategori_slug' => 'bakti-sosial', 'tanggal_kegiatan' => '2026-03-25', 'agenda_slug' => 'bakti-sosial-kader-gmni'],
            ['nama' => 'Aksi Pendidikan Murah', 'deskripsi' => 'Aksi menuntut pendidikan yang terjangkau.', 'kategori_slug' => 'aksi-massa', 'tanggal_kegiatan' => '2026-04-02', 'agenda_slug' => 'audiensi-kebijakan-pendidikan-daerah'],
            ['nama' => 'Konsolidasi Akbar Komisariat', 'deskripsi' => 'Konsolidasi akbar seluruh komisariat GMNI Sukabumi Raya.', 'kategori_slug' => 'rapat-konsolidasi', 'tanggal_kegiatan' => '2026-04-20', 'agenda_slug' => 'konsolidasi-akbar-kader'],
        ];

        foreach ($items as $item) {
            $kategoriId = Kategori::query()->where('slug', $item['kategori_slug'])->where('tipe', 'galeri')->value('id');
            $agendaId = \App\Models\Agenda::query()->where('slug', $item['agenda_slug'])->value('id');

            $galeri = Galeri::query()->updateOrCreate(
                [
                    'nama' => $item['nama'],
                    'tanggal_kegiatan' => $item['tanggal_kegiatan'],
                ],
                [
                    'kategori_id' => $kategoriId,
                    'agenda_id' => $agendaId,
                    'deskripsi' => $item['deskripsi'],
                ],
            );

            $this->attachMedia($galeri, 'galeri', public_path('images/home-galeri.jpg'));
        }
    }

    private function attachMedia(Galeri $model, string $collection, string $path): void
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
