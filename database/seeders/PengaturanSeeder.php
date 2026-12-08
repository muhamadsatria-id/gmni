<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $pengaturan = Pengaturan::query()->updateOrCreate(
            ['nama_situs' => 'GMNI Sukabumi Raya'],
            [
                'tagline' => 'Pejuang Pemikir - Pemikir Pejuang',
                'judul_footer' => 'DPC GMNI Sukabumi Raya',
                'alamat_footer' => 'Sukabumi Raya, Jawa Barat, Indonesia',
                'email_kontak' => 'dpc@gmni-sukabumi.or.id',
                'telepon_kontak' => '+62 812-0000-0000',
                'google_site_verification' => null,
                'bing_site_verification' => null,
            ],
        );

        $this->attachMedia($pengaturan, 'logo', public_path('images/gmni-crest.jpg'));
        $this->attachMedia($pengaturan, 'logo_3d', public_path('images/gmni-crest.jpg'));
        $this->attachMedia($pengaturan, 'favicon', public_path('images/gmni-crest.jpg'));
    }

    private function attachMedia(Pengaturan $model, string $collection, string $path): void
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
