<?php

namespace App\Models;

use App\Models\Concerns\ClearsResponseCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Table('pengaturan')]
#[Fillable([
    'nama_situs',
    'tagline',
    'judul_footer',
    'alamat_footer',
    'email_kontak',
    'telepon_kontak',
    'google_site_verification',
    'bing_site_verification',
])]
class Pengaturan extends Model implements HasMedia
{
    use ClearsResponseCache, HasSEO, InteractsWithMedia;

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('favicon')
            ->useDisk('public')
            ->acceptsMimeTypes([
                'image/x-icon',
                'image/vnd.microsoft.icon',
                'image/png',
                'image/svg+xml',
            ])
            ->singleFile();

        $this->addMediaCollection('logo')
            ->useDisk('public')
            ->singleFile();

        $this->addMediaCollection('logo_3d')
            ->useDisk('public')
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->performOnCollections('logo', 'logo_3d');
    }
}
