<?php

namespace Database\Seeders;

use App\Models\Karya;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class KaryaSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('email', 'admin@gmni.test')->value('id') ?? User::query()->value('id');

        $items = [
            ['judul' => 'Marhaenisme dan Tantangan Keadilan Sosial di Sukabumi Raya', 'slug' => 'marhaenisme-dan-tantangan-keadilan-sosial', 'kategori_slug' => 'kajian-sosial', 'penulis_nama' => 'Rizky Maulana', 'abstrak' => 'Kajian ini membahas relevansi Marhaenisme dalam membaca persoalan ketimpangan sosial di Sukabumi Raya.', 'kata_kunci' => 'marhaenisme, keadilan sosial, sukabumi', 'isi' => "Tulisan ini menguraikan kondisi sosial ekonomi masyarakat Sukabumi Raya dan menawarkan cara baca Marhaenisme sebagai perspektif gerakan.\n\nKader diajak menghubungkan analisis sosial dengan praktik pengorganisasian.", 'dapus' => "Soekarno. (1960). Marhaen dan Proletar.\nGMNI. (2024). Dokumen Kaderisasi Nasional.", 'jumlah_halaman' => 14, 'format_berkas' => 'PDF', 'ukuran_file' => '1,2 MB', 'status' => 'published', 'published_at' => now()->subDays(3)],
            ['judul' => 'Pendidikan Kritis sebagai Basis Kaderisasi GMNI', 'slug' => 'pendidikan-kritis-sebagai-basis-kaderisasi-gmni', 'kategori_slug' => 'pendidikan', 'penulis_nama' => 'Siti Nurhaliza', 'abstrak' => 'Artikel ini menekankan pentingnya pendidikan kritis dalam membentuk kader pejuang pemikir.', 'kata_kunci' => 'pendidikan kritis, kaderisasi, gmni', 'isi' => "Pendidikan kritis membantu kader memahami realitas secara struktural.\n\nTulisan ini memetakan praktik pendidikan kader yang dialogis, reflektif, dan berpihak pada rakyat.", 'dapus' => "Freire, P. (1970). Pedagogy of the Oppressed.\nGMNI Sukabumi. (2025). Catatan Kaderisasi.", 'jumlah_halaman' => 10, 'format_berkas' => 'PDF', 'ukuran_file' => '900 KB', 'status' => 'published', 'published_at' => now()->subDays(7)],
            ['judul' => 'Kebijakan Publik dan Perjuangan Ekonomi Rakyat Marhaen', 'slug' => 'kebijakan-publik-dan-perjuangan-ekonomi-rakyat-marhaen', 'kategori_slug' => 'politik-kebijakan', 'penulis_nama' => 'Dimas Pratama', 'abstrak' => 'Analisis kebijakan publik lokal dan dampaknya terhadap ekonomi rakyat kecil.', 'kata_kunci' => 'kebijakan publik, ekonomi rakyat, marhaen', 'isi' => "Kebijakan publik perlu diuji dari sisi keberpihakan pada rakyat kecil.\n\nKarya ini mengusulkan agenda advokasi berbasis data dan kebutuhan komunitas.", 'dapus' => "Bappeda Sukabumi. (2025). Data Pembangunan Daerah.\nSoekarno. (1963). Ekonomi Berdikari.", 'jumlah_halaman' => 18, 'format_berkas' => 'PDF', 'ukuran_file' => '1,8 MB', 'status' => 'published', 'published_at' => now()->subDays(1)],
            ['judul' => 'Gerakan Mahasiswa dan Politik Moral di Era Digital', 'slug' => 'gerakan-mahasiswa-dan-politik-moral-era-digital', 'kategori_slug' => 'politik-kebijakan', 'penulis_nama' => 'Aulia Rahman', 'abstrak' => 'Kajian tentang peran gerakan mahasiswa dalam menjaga politik moral di ruang digital.', 'kata_kunci' => 'gerakan mahasiswa, politik moral, digital', 'isi' => "Ruang digital membuka medan baru perjuangan gagasan.\n\nKader perlu menjaga etika, data, dan keberpihakan dalam advokasi digital.", 'dapus' => "Castells, M. (2012). Networks of Outrage and Hope.\nGMNI. (2024). Panduan Advokasi.", 'jumlah_halaman' => 12, 'format_berkas' => 'PDF', 'ukuran_file' => '1,1 MB', 'status' => 'published', 'published_at' => now()->subDays(4)],
            ['judul' => 'Koperasi sebagai Jalan Ekonomi Kerakyatan Marhaen', 'slug' => 'koperasi-sebagai-jalan-ekonomi-kerakyatan-marhaen', 'kategori_slug' => 'ekonomi-rakyat', 'penulis_nama' => 'Nanda Putri', 'abstrak' => 'Tulisan ini mengkaji koperasi sebagai instrumen ekonomi kerakyatan.', 'kata_kunci' => 'koperasi, ekonomi rakyat, marhaen', 'isi' => "Koperasi dapat menjadi sarana kemandirian ekonomi rakyat kecil.\n\nGerakan perlu mendorong praktik ekonomi solidaritas di tingkat lokal.", 'dapus' => "Hatta, M. (1954). Ekonomi Koperasi.\nKemenkop. (2024). Data Koperasi.", 'jumlah_halaman' => 16, 'format_berkas' => 'PDF', 'ukuran_file' => '1,4 MB', 'status' => 'published', 'published_at' => now()->subDays(9)],
            ['judul' => 'Sejarah Pergerakan GMNI di Sukabumi Raya', 'slug' => 'sejarah-pergerakan-gmni-di-sukabumi-raya', 'kategori_slug' => 'budaya-sejarah', 'penulis_nama' => 'Fajar Hidayat', 'abstrak' => 'Catatan sejarah singkat dinamika pergerakan GMNI di Sukabumi Raya.', 'kata_kunci' => 'sejarah, gmni, sukabumi raya', 'isi' => "Pergerakan GMNI di Sukabumi Raya tumbuh dari tradisi intelektual dan kepedulian sosial.\n\nTulisan ini merangkum fase-fase penting organisasi.", 'dapus' => "Arsip DPC GMNI Sukabumi. (2023). Dokumen Organisasi.", 'jumlah_halaman' => 20, 'format_berkas' => 'PDF', 'ukuran_file' => '2,0 MB', 'status' => 'published', 'published_at' => now()->subDays(10)],
            ['judul' => 'Peran Kader dalam Advokasi Kebijakan Pendidikan Daerah', 'slug' => 'peran-kader-dalam-advokasi-kebijakan-pendidikan-daerah', 'kategori_slug' => 'pendidikan', 'penulis_nama' => 'Rina Wulandari', 'abstrak' => 'Kajian peran kader dalam advokasi kebijakan pendidikan daerah.', 'kata_kunci' => 'advokasi, pendidikan, kader', 'isi' => "Kader GMNI dapat menjadi jembatan aspirasi masyarakat dalam kebijakan pendidikan.\n\nAdvokasi perlu berbasis data dan pengalaman lapangan.", 'dapus' => "Kemendikbud. (2024). Laporan Pendidikan.\nGMNI. (2025). Naskah Advokasi.", 'jumlah_halaman' => 11, 'format_berkas' => 'PDF', 'ukuran_file' => '950 KB', 'status' => 'published', 'published_at' => now()->subDays(6)],
            ['judul' => 'Ketimpangan Akses Kerja dan Respons Gerakan Mahasiswa', 'slug' => 'ketimpangan-akses-kerja-dan-respons-gerakan-mahasiswa', 'kategori_slug' => 'kajian-sosial', 'penulis_nama' => 'Agus Saputra', 'abstrak' => 'Analisis ketimpangan akses kerja bagi pemuda dan respons gerakan mahasiswa.', 'kata_kunci' => 'ketimpangan, kerja, pemuda', 'isi' => "Akses kerja yang timpang menuntut kehadiran gerakan mahasiswa.\n\nKarya ini menawarkan agenda riset dan advokasi berbasis komunitas.", 'dapus' => "BPS. (2025). Statistik Ketenagakerjaan.\nSoekarno. (1957). Marhaenisme.", 'jumlah_halaman' => 15, 'format_berkas' => 'PDF', 'ukuran_file' => '1,3 MB', 'status' => 'published', 'published_at' => now()->subDays(13)],
            ['judul' => 'Budaya Literasi sebagai Tradisi Intelektual Kader', 'slug' => 'budaya-literasi-sebagai-tradisi-intelektual-kader', 'kategori_slug' => 'budaya-sejarah', 'penulis_nama' => 'Maya Sari', 'abstrak' => 'Esai tentang pentingnya budaya literasi dalam tradisi intelektual kader GMNI.', 'kata_kunci' => 'literasi, intelektual, kader', 'isi' => "Tradisi membaca dan menulis adalah napas gerakan intelektual.\n\nKader perlu merawat literasi sebagai praktik organisasi.", 'dapus' => "Freire, P. (1985). The Politics of Education.", 'jumlah_halaman' => 9, 'format_berkas' => 'PDF', 'ukuran_file' => '800 KB', 'status' => 'published', 'published_at' => now()->subDays(2)],
            ['judul' => 'Pemetaan Masalah Sosial di Wilayah Sukabumi Selatan', 'slug' => 'pemetaan-masalah-sosial-di-wilayah-sukabumi-selatan', 'kategori_slug' => 'kajian-sosial', 'penulis_nama' => 'Ilham Fauzi', 'abstrak' => 'Pemetaan awal masalah sosial di wilayah Sukabumi Selatan.', 'kata_kunci' => 'pemetaan sosial, sukabumi selatan, kajian', 'isi' => "Wilayah pesisir dan pedesaan menghadapi persoalan akses layanan dasar.\n\nPemetaan ini menjadi dasar agenda pengabdian kader.", 'dapus' => "BPS Sukabumi. (2024). Profil Daerah.\nGMNI. (2025). Catatan Kajian.", 'jumlah_halaman' => 17, 'format_berkas' => 'PDF', 'ukuran_file' => '1,6 MB', 'status' => 'published', 'published_at' => now()->subDays(21)],
            ['judul' => 'Narasi Kebangsaan dan Tugas Kader Pejuang Pemikir', 'slug' => 'narasi-kebangsaan-dan-tugas-kader-pejuang-pemikir', 'kategori_slug' => 'politik-kebijakan', 'penulis_nama' => 'Dewi Lestari', 'abstrak' => 'Refleksi tentang narasi kebangsaan dan peran kader pejuang pemikir.', 'kata_kunci' => 'kebangsaan, kader, marhaenisme', 'isi' => "Kader perlu merawat narasi kebangsaan yang inklusif dan berpihak.\n\nTulisan ini menghubungkan ideologi dengan praksis organisasi.", 'dapus' => "Soekarno. (1945). Pancasila.\nGMNI. (2024). Modul Ideologi.", 'jumlah_halaman' => 13, 'format_berkas' => 'PDF', 'ukuran_file' => '1,0 MB', 'status' => 'published', 'published_at' => now()->subDays(8)],
            ['judul' => 'Arah Kaderisasi GMNI dalam Membaca Tantangan Zaman', 'slug' => 'arah-kaderisasi-gmni-dalam-membaca-tantangan-zaman', 'kategori_slug' => 'pendidikan', 'penulis_nama' => 'Bima Aditya', 'abstrak' => 'Kertas kajian tentang arah kaderisasi GMNI menghadapi tantangan zaman.', 'kata_kunci' => 'kaderisasi, tantangan zaman, gmni', 'isi' => "Kaderisasi harus menjawab perubahan sosial, teknologi, dan ekonomi.\n\nKurikulum kader perlu adaptif tanpa kehilangan ideologi.", 'dapus' => "GMNI. (2024). Pedoman Kaderisasi.\nSoekarno. (1960). Marhaenisme.", 'jumlah_halaman' => 12, 'format_berkas' => 'PDF', 'ukuran_file' => '1,1 MB', 'status' => 'published', 'published_at' => now()->subDays(5)],
            ['judul' => 'Perempuan Marhaen dan Ruang Kepemimpinan Organisasi', 'slug' => 'perempuan-marhaen-dan-ruang-kepemimpinan-organisasi', 'kategori_slug' => 'kajian-sosial', 'penulis_nama' => 'Hana Fitriani', 'abstrak' => 'Kajian tentang peran perempuan marhaen dalam kepemimpinan organisasi.', 'kata_kunci' => 'perempuan, marhaen, kepemimpinan', 'isi' => "Perempuan marhaen memiliki peran penting dalam gerakan sosial.\n\nOrganisasi perlu membuka ruang kepemimpinan yang adil dan aman.", 'dapus' => "Fakih, M. (1996). Analisis Gender.\nGMNI. (2025). Catatan Organisasi.", 'jumlah_halaman' => 11, 'format_berkas' => 'PDF', 'ukuran_file' => '980 KB', 'status' => 'published', 'published_at' => now()->subDays(17)],
            ['judul' => 'Ekonomi Kreatif Anak Muda sebagai Basis Kemandirian', 'slug' => 'ekonomi-kreatif-anak-muda-sebagai-basis-kemandirian', 'kategori_slug' => 'ekonomi-rakyat', 'penulis_nama' => 'Rendi Kurniawan', 'abstrak' => 'Tulisan tentang ekonomi kreatif anak muda sebagai basis kemandirian.', 'kata_kunci' => 'ekonomi kreatif, anak muda, kemandirian', 'isi' => "Anak muda dapat membangun kemandirian ekonomi melalui kerja kolektif.\n\nGerakan perlu mendampingi inisiatif ekonomi komunitas.", 'dapus' => "Kemenkop. (2024). Ekonomi Kreatif.\nHatta, M. (1954). Koperasi.", 'jumlah_halaman' => 10, 'format_berkas' => 'PDF', 'ukuran_file' => '1,0 MB', 'status' => 'published', 'published_at' => now()->subDays(19)],
            ['judul' => 'Memahami Demokrasi Lokal dari Perspektif Warga Marhaen', 'slug' => 'memahami-demokrasi-lokal-dari-perspektif-warga-marhaen', 'kategori_slug' => 'politik-kebijakan', 'penulis_nama' => 'Yusuf Ramadhan', 'abstrak' => 'Kajian demokrasi lokal dari perspektif warga marhaen.', 'kata_kunci' => 'demokrasi lokal, marhaen, politik', 'isi' => "Demokrasi lokal harus memberi ruang suara bagi warga marhaen.\n\nPartisipasi warga menjadi kunci kebijakan yang adil.", 'dapus' => "Bappeda Sukabumi. (2025). RPJMD.\nSoekarno. (1957). Marhaenisme.", 'jumlah_halaman' => 14, 'format_berkas' => 'PDF', 'ukuran_file' => '1,2 MB', 'status' => 'published', 'published_at' => now()->subDays(23)],
        ];

        foreach ($items as $item) {
            $kategoriId = Kategori::query()->where('slug', $item['kategori_slug'])->where('tipe', 'karya')->value('id');

            $karya = Karya::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'kategori_id' => $kategoriId,
                    'user_id' => $authorId,
                    'penulis_nama' => $item['penulis_nama'],
                    'judul' => $item['judul'],
                    'abstrak' => $item['abstrak'],
                    'kata_kunci' => $item['kata_kunci'],
                    'isi' => $item['isi'],
                    'dapus' => $item['dapus'],
                    'jumlah_halaman' => $item['jumlah_halaman'],
                    'format_berkas' => $item['format_berkas'],
                    'ukuran_file' => $item['ukuran_file'],
                    'status' => $item['status'],
                    'published_at' => $item['published_at'],
                    'is_public_download' => true,
                ],
            );

            $this->attachMedia($karya, 'cover', public_path('images/home-karya.jpg'));
        }
    }

    private function attachMedia(Karya $model, string $collection, string $path): void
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
