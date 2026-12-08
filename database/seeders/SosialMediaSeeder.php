<?php

namespace Database\Seeders;

use App\Models\SosialMedia;
use Illuminate\Database\Seeder;

class SosialMediaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['platform' => 'instagram', 'label' => 'Instagram GMNI Sukabumi', 'url' => 'https://instagram.com/gmnisukabumi', 'icon' => 'instagram', 'urutan' => 1, 'is_active' => true],
            ['platform' => 'facebook', 'label' => 'Facebook GMNI Sukabumi', 'url' => 'https://facebook.com/gmnisukabumi', 'icon' => 'facebook', 'urutan' => 2, 'is_active' => true],
            ['platform' => 'youtube', 'label' => 'YouTube GMNI Sukabumi', 'url' => 'https://youtube.com/@gmnisukabumi', 'icon' => 'youtube', 'urutan' => 3, 'is_active' => true],
            ['platform' => 'x', 'label' => 'X GMNI Sukabumi', 'url' => 'https://x.com/gmnisukabumi', 'icon' => 'x', 'urutan' => 4, 'is_active' => true],
            ['platform' => 'tiktok', 'label' => 'TikTok GMNI Sukabumi', 'url' => 'https://tiktok.com/@gmnisukabumi', 'icon' => 'tiktok', 'urutan' => 5, 'is_active' => true],
            ['platform' => 'whatsapp', 'label' => 'WhatsApp GMNI Sukabumi', 'url' => 'https://wa.me/6281200000000', 'icon' => 'whatsapp', 'urutan' => 6, 'is_active' => true],
        ];

        foreach ($items as $item) {
            SosialMedia::query()->updateOrCreate(
                ['platform' => $item['platform'], 'label' => $item['label']],
                $item,
            );
        }
    }
}
