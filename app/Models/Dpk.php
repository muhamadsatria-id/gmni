<?php

namespace App\Models;

use App\Models\Concerns\ClearsResponseCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Table('dpk')]
#[Fillable(['nama', 'slug', 'alamat', 'kontak', 'is_active'])]
class Dpk extends Model implements HasMedia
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
            'is_active' => 'boolean',
        ];
    }

    public function anggota(): HasMany
    {
        return $this->hasMany(Anggota::class, 'dpk_id');
    }

    public function struktural(): HasMany
    {
        return $this->hasMany(Struktural::class, 'dpk_id');
    }

    public function maps(): HasMany
    {
        return $this->hasMany(Maps::class, 'dpk_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function logoUrl(): string
    {
        return $this->getFirstMediaUrl('logo', 'webp') ?: asset('images/gmni-crest.jpg');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->useDisk('public')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->performOnCollections('logo');
    }
}
