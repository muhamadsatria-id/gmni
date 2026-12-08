<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('email', 'admin@gmni.test')->value('id') ?? User::query()->value('id');

        $items = [
            [
                'judul' => 'DPC GMNI Sukabumi Raya Gelar Konsolidasi Kader Awal Tahun',
                'slug' => 'konsolidasi-kader-awal-tahun',
                'kategori_slug' => 'kegiatan',
                'kata_kunci' => 'konsolidasi, kader, gmni sukabumi',
                'isi' => 'DPC GMNI Sukabumi Raya menggelar konsolidasi kader awal tahun untuk menyatukan arah gerak organisasi.

Kegiatan ini membahas agenda perjuangan, kaderisasi, dan penguatan basis kampus.',
                'status' => 'published',
                'published_at' => now()->subDays(2),
                'views' => 120,
            ],
            [
                'judul' => 'Siaran Pers: GMNI Sukabumi Raya Kawal Isu Pendidikan dan Kesejahteraan Marhaen',
                'slug' => 'siaran-pers-kawal-isu-pendidikan-marhaen',
                'kategori_slug' => 'siaran-pers',
                'kata_kunci' => 'siaran pers, pendidikan, marhaen',
                'isi' => 'GMNI Sukabumi Raya menyampaikan sikap atas isu pendidikan dan kesejahteraan rakyat kecil.

Organisasi menegaskan pentingnya keberpihakan negara pada kaum Marhaen.',
                'status' => 'published',
                'published_at' => now()->subDays(5),
                'views' => 86,
            ],
            [
                'judul' => 'Opini Kader: Membaca Ulang Marhaenisme di Tengah Krisis Sosial',
                'slug' => 'opini-membaca-ulang-marhaenisme',
                'kategori_slug' => 'opini',
                'kata_kunci' => 'marhaenisme, opini, kader',
                'isi' => 'Marhaenisme tetap relevan sebagai alat baca realitas sosial Indonesia.

Kader GMNI diajak merawat tradisi intelektual sekaligus kerja gerakan.',
                'status' => 'published',
                'published_at' => now()->subDays(1),
                'views' => 54,
            ],
            [
                'judul' => 'Diskusi Publik GMNI Bahas Kedaulatan Pangan Rakyat',
                'slug' => 'diskusi-publik-kedaulatan-pangan-rakyat',
                'kategori_slug' => 'advokasi',
                'kata_kunci' => 'pangan, rakyat, advokasi',
                'isi' => 'GMNI menggelar diskusi publik membahas kedaulatan pangan dan nasib petani kecil.

Forum ini menghadirkan kader dan mahasiswa untuk merumuskan sikap gerakan.',
                'status' => 'published',
                'published_at' => now()->subDays(3),
                'views' => 41,
            ],
            [
                'judul' => 'Kader GMNI Ikuti Pendidikan Ideologi Marhaenisme',
                'slug' => 'pendidikan-ideologi-marhaenisme',
                'kategori_slug' => 'kaderisasi-berita',
                'kata_kunci' => 'ideologi, marhaenisme, kaderisasi',
                'isi' => 'Pendidikan ideologi Marhaenisme digelar untuk memperkuat fondasi perjuangan kader.

Materi menekankan pembacaan realitas sosial dan keberpihakan pada rakyat kecil.',
                'status' => 'published',
                'published_at' => now()->subDays(6),
                'views' => 63,
            ],
            [
                'judul' => 'GMNI Sukabumi Raya Suarakan Penolakan Kekerasan terhadap Mahasiswa',
                'slug' => 'penolakan-kekerasan-terhadap-mahasiswa',
                'kategori_slug' => 'siaran-pers',
                'kata_kunci' => 'mahasiswa, kekerasan, siaran pers',
                'isi' => 'DPC GMNI Sukabumi Raya menolak segala bentuk kekerasan terhadap mahasiswa.

Organisasi menuntut ruang demokrasi kampus tetap aman dan bermartabat.',
                'status' => 'published',
                'published_at' => now()->subDays(8),
                'views' => 77,
            ],
            [
                'judul' => 'Kegiatan Bakti Sosial Kader di Wilayah Pesisir Sukabumi',
                'slug' => 'bakti-sosial-kader-pesisir-sukabumi',
                'kategori_slug' => 'kegiatan',
                'kata_kunci' => 'bakti sosial, kader, sukabumi',
                'isi' => 'Kader GMNI melaksanakan bakti sosial bersama warga pesisir Sukabumi.

Kegiatan ini memperkuat kedekatan organisasi dengan masyarakat marhaen.',
                'status' => 'published',
                'published_at' => now()->subDays(9),
                'views' => 35,
            ],
            [
                'judul' => 'Opini: Pendidikan Tinggi dan Tanggung Jawab Sosial Kampus',
                'slug' => 'opini-pendidikan-tinggi-tanggung-jawab-sosial',
                'kategori_slug' => 'opini',
                'kata_kunci' => 'pendidikan tinggi, kampus, opini',
                'isi' => 'Kampus perlu hadir menjawab persoalan sosial di sekitar masyarakat.

Tulisan ini mengajak civitas akademika memperkuat tradisi pengabdian.',
                'status' => 'published',
                'published_at' => now()->subDays(11),
                'views' => 29,
            ],
            [
                'judul' => 'GMNI Dorong Transparansi Kebijakan Publik Daerah',
                'slug' => 'gmni-dorong-transparansi-kebijakan-publik',
                'kategori_slug' => 'advokasi',
                'kata_kunci' => 'kebijakan publik, transparansi, advokasi',
                'isi' => 'GMNI mendorong transparansi kebijakan publik daerah agar berpihak pada warga.

Kader menilai partisipasi publik penting dalam pengawasan kebijakan.',
                'status' => 'published',
                'published_at' => now()->subDays(12),
                'views' => 48,
            ],
            [
                'judul' => 'Rapat Kerja Komisariat Susun Program Perjuangan',
                'slug' => 'rapat-kerja-komisariat-program-perjuangan',
                'kategori_slug' => 'kegiatan',
                'kata_kunci' => 'rapat kerja, komisariat, program',
                'isi' => 'Komisariat GMNI menyusun program perjuangan satu periode ke depan.

Rapat kerja membahas kaderisasi, kajian, dan pengabdian masyarakat.',
                'status' => 'published',
                'published_at' => now()->subDays(14),
                'views' => 22,
            ],
            [
                'judul' => 'Siaran Pers: Sikap GMNI atas Kenaikan Biaya Pendidikan',
                'slug' => 'sikap-gmni-atas-kenaikan-biaya-pendidikan',
                'kategori_slug' => 'siaran-pers',
                'kata_kunci' => 'biaya pendidikan, siaran pers, mahasiswa',
                'isi' => 'GMNI menyampaikan sikap kritis atas kenaikan biaya pendidikan.

Organisasi menuntut kebijakan pendidikan yang adil dan terjangkau.',
                'status' => 'published',
                'published_at' => now()->subDays(15),
                'views' => 91,
            ],
            [
                'judul' => 'Kader Muda GMNI Belajar Menulis Opini Pergerakan',
                'slug' => 'kader-muda-belajar-menulis-opini',
                'kategori_slug' => 'kaderisasi-berita',
                'kata_kunci' => 'menulis, opini, kader muda',
                'isi' => 'Latihan menulis opini digelar untuk menumbuhkan budaya literasi kader.

Peserta belajar menyusun argumen yang berpihak pada kepentingan rakyat.',
                'status' => 'published',
                'published_at' => now()->subDays(16),
                'views' => 33,
            ],
            [
                'judul' => 'Opini: Ekonomi Kerakyatan dalam Perspektif Marhaen',
                'slug' => 'opini-ekonomi-kerakyatan-perspektif-marhaen',
                'kategori_slug' => 'opini',
                'kata_kunci' => 'ekonomi kerakyatan, marhaen, opini',
                'isi' => 'Ekonomi kerakyatan perlu menjadi arah pembangunan daerah.

Artikel ini menegaskan pentingnya keberpihakan pada pelaku usaha kecil.',
                'status' => 'published',
                'published_at' => now()->subDays(18),
                'views' => 27,
            ],
            [
                'judul' => 'GMNI Kawal Aspirasi Buruh dan Pekerja Informal',
                'slug' => 'gmni-kawal-aspirasi-buruh-pekerja-informal',
                'kategori_slug' => 'advokasi',
                'kata_kunci' => 'buruh, pekerja informal, advokasi',
                'isi' => 'GMNI mengawal aspirasi buruh dan pekerja informal di Sukabumi Raya.

Aksi ini menuntut perlindungan kerja dan jaminan sosial yang layak.',
                'status' => 'published',
                'published_at' => now()->subDays(20),
                'views' => 58,
            ],
            [
                'judul' => 'Konsolidasi Akbar Kader GMNI Se-Sukabumi Raya',
                'slug' => 'konsolidasi-akbar-kader-se-sukabumi-raya',
                'kategori_slug' => 'kegiatan',
                'kata_kunci' => 'konsolidasi, kader, sukabumi raya',
                'isi' => 'Konsolidasi akbar mempertemukan kader dari berbagai komisariat.

Kegiatan ini memperkuat solidaritas dan arah gerak organisasi.',
                'status' => 'published',
                'published_at' => now()->subDays(22),
                'views' => 67,
            ],
        ];

        foreach ($items as $item) {
            $kategoriId = Kategori::query()->where('slug', $item['kategori_slug'])->where('tipe', 'berita')->value('id');
            $berita = Berita::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'kategori_id' => $kategoriId,
                    'user_id' => $authorId,
                    'judul' => $item['judul'],
                    'kata_kunci' => $item['kata_kunci'],
                    'isi' => $item['isi'],
                    'status' => $item['status'],
                    'published_at' => $item['published_at'],
                    'views' => $item['views'],
                ],
            );

            $this->attachMedia($berita, 'thumbnail', public_path('images/home-berita.jpg'));
        }
    }

    private function attachMedia(Berita $model, string $collection, string $path): void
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
