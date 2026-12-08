<?php

namespace App\Models;

use App\Models\Concerns\ClearsResponseCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Table('karya')]
#[Fillable([
    'kategori_id',
    'user_id',
    'penulis_nama',
    'judul',
    'slug',
    'abstrak',
    'kata_kunci',
    'isi',
    'dapus',
    'jumlah_halaman',
    'format_berkas',
    'ukuran_file',
    'status',
    'is_public_download',
    'published_at',
])]
class Karya extends Model implements HasMedia
{
    use ClearsResponseCache, HasSEO, InteractsWithMedia, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'jumlah_halaman' => 'integer',
            'is_public_download' => 'boolean',
        ];
    }

    public function jumlahHalamanLabel(): string
    {
        return $this->jumlah_halaman
            ? number_format($this->jumlah_halaman, 0, ',', '.').' halaman'
            : '-';
    }

    public function formatBerkasLabel(): string
    {
        if (filled($this->format_berkas)) {
            return (string) $this->format_berkas;
        }

        $dokumen = $this->getFirstMedia('dokumen');

        if (! $dokumen) {
            return '-';
        }

        $extension = strtoupper((string) $dokumen->extension);

        return $extension !== '' ? $extension : ($dokumen->mime_type ?: '-');
    }

    public function ukuranFileLabel(): string
    {
        if (filled($this->ukuran_file)) {
            return (string) $this->ukuran_file;
        }

        $dokumen = $this->getFirstMedia('dokumen');

        return $dokumen?->size ? $this->formatBytes((int) $dokumen->size) : '-';
    }

    public function coverUrl(): string
    {
        return $this->getFirstMediaUrl('cover', 'webp') ?: asset('images/home-karya.jpg');
    }

    public function dokumenUrl(): ?string
    {
        return $this->getFirstMediaUrl('dokumen') ?: null;
    }

    public function canDownloadDokumen(?User $user): bool
    {
        if ($this->is_public_download) {
            return true;
        }

        if (! $user instanceof User || ! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->role === 'anggota') {
            $anggota = $user->relationLoaded('anggota') ? $user->anggota : $user->anggota()->first();

            return $anggota === null || $anggota->status_keanggotaan === 'aktif';
        }

        return false;
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '-';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);

        return number_format($bytes / (1024 ** $power), 1, ',', '.').' '.$units[$power];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(function (Builder $query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('dokumen')
            ->acceptsMimeTypes(['application/pdf'])
            ->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('webp')
            ->format('webp')
            ->performOnCollections('cover');
    }
}
