<?php

namespace App\Models;

use App\Models\Concerns\ClearsResponseCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Table('galeri')]
#[Fillable(['kategori_id', 'agenda_id', 'nama', 'deskripsi', 'tanggal_kegiatan'])]
class Galeri extends Model implements HasMedia
{
    use ClearsResponseCache, InteractsWithMedia, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    public function coverUrl(): string
    {
        $media = $this->getFirstMedia('galeri');

        if (! $media) {
            return asset('images/home-galeri.jpg');
        }

        return $media->hasGeneratedConversion('webp')
            ? $media->getUrl('webp')
            : $media->getUrl();
    }

    public function fotoCount(): int
    {
        $count = $this->getAttribute('galeri_media_count');

        if (is_numeric($count)) {
            return (int) $count;
        }

        if ($this->relationLoaded('media')) {
            return $this->getMedia('galeri')->count();
        }

        return $this->media()->where('collection_name', 'galeri')->count();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('galeri');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')->format('webp');
    }
}
