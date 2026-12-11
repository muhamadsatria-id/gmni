<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Table('anggota')]
#[Fillable([
    'user_id',
    'dpk_id',
    'nama',
    'no_kta',
    'barcode',
    'alamat',
    'no_hp',
    'tanggal_lahir',
    'jenis_kelamin',
    'strata',
    'kampus',
    'jurusan',
    'jenjang_kaderisasi',
    'jabatan',
    'status_keanggotaan',
])]
class Anggota extends Model implements HasMedia
{
    use InteractsWithMedia, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dpk(): BelongsTo
    {
        return $this->belongsTo(Dpk::class, 'dpk_id');
    }

    public function riwayatKaderisasi(): HasMany
    {
        return $this->hasMany(RiwayatKaderisasi::class, 'anggota_id');
    }

    public function struktural(): HasMany
    {
        return $this->hasMany(Struktural::class, 'anggota_id');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')->useDisk('public')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')->format('webp');
    }
}
