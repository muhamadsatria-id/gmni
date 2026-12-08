<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['tipe' => 'berita', 'nama' => 'Siaran Pers', 'slug' => 'siaran-pers', 'deskripsi' => 'Pernyataan resmi dan kabar organisasi.'],
            ['tipe' => 'berita', 'nama' => 'Kegiatan', 'slug' => 'kegiatan', 'deskripsi' => 'Liputan kegiatan kader dan organisasi.'],
            ['tipe' => 'berita', 'nama' => 'Opini', 'slug' => 'opini', 'deskripsi' => 'Pandangan kader atas isu sosial-politik.'],
            ['tipe' => 'berita', 'nama' => 'Advokasi', 'slug' => 'advokasi', 'deskripsi' => 'Liputan advokasi dan pembelaan rakyat.'],
            ['tipe' => 'berita', 'nama' => 'Kaderisasi', 'slug' => 'kaderisasi-berita', 'deskripsi' => 'Berita seputar kaderisasi organisasi.'],
            ['tipe' => 'karya', 'nama' => 'Kajian Sosial', 'slug' => 'kajian-sosial', 'deskripsi' => 'Kajian isu sosial dan kemasyarakatan.'],
            ['tipe' => 'karya', 'nama' => 'Politik & Kebijakan', 'slug' => 'politik-kebijakan', 'deskripsi' => 'Analisis politik dan kebijakan publik.'],
            ['tipe' => 'karya', 'nama' => 'Pendidikan', 'slug' => 'pendidikan', 'deskripsi' => 'Tulisan tentang pendidikan dan kaderisasi.'],
            ['tipe' => 'karya', 'nama' => 'Ekonomi Rakyat', 'slug' => 'ekonomi-rakyat', 'deskripsi' => 'Kajian ekonomi kerakyatan dan marhaen.'],
            ['tipe' => 'karya', 'nama' => 'Budaya & Sejarah', 'slug' => 'budaya-sejarah', 'deskripsi' => 'Kajian budaya, sejarah, dan pergerakan.'],
            ['tipe' => 'agenda', 'nama' => 'Rapat Kerja', 'slug' => 'rapat-kerja', 'deskripsi' => 'Agenda rapat dan konsolidasi organisasi.'],
            ['tipe' => 'agenda', 'nama' => 'Aksi & Advokasi', 'slug' => 'aksi-advokasi', 'deskripsi' => 'Agenda aksi dan advokasi publik.'],
            ['tipe' => 'agenda', 'nama' => 'Kaderisasi', 'slug' => 'kaderisasi-agenda', 'deskripsi' => 'Agenda pendidikan dan kaderisasi.'],
            ['tipe' => 'agenda', 'nama' => 'Diskusi Publik', 'slug' => 'diskusi-publik', 'deskripsi' => 'Forum diskusi dan kajian publik.'],
            ['tipe' => 'agenda', 'nama' => 'Kerja Sosial', 'slug' => 'kerja-sosial', 'deskripsi' => 'Agenda pengabdian dan kerja sosial.'],
            ['tipe' => 'galeri', 'nama' => 'Dokumentasi Kegiatan', 'slug' => 'dokumentasi-kegiatan', 'deskripsi' => 'Dokumentasi kegiatan organisasi.'],
            ['tipe' => 'galeri', 'nama' => 'Kaderisasi', 'slug' => 'kaderisasi-galeri', 'deskripsi' => 'Dokumentasi proses kaderisasi.'],
            ['tipe' => 'galeri', 'nama' => 'Aksi Massa', 'slug' => 'aksi-massa', 'deskripsi' => 'Dokumentasi aksi dan advokasi.'],
            ['tipe' => 'galeri', 'nama' => 'Rapat & Konsolidasi', 'slug' => 'rapat-konsolidasi', 'deskripsi' => 'Dokumentasi rapat dan konsolidasi.'],
            ['tipe' => 'galeri', 'nama' => 'Bakti Sosial', 'slug' => 'bakti-sosial', 'deskripsi' => 'Dokumentasi kegiatan bakti sosial.'],
        ];

        foreach ($items as $item) {
            Kategori::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item,
            );
        }
    }
}
