<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('kategori')]
#[Fillable(['tipe', 'nama', 'slug', 'deskripsi'])]
class Kategori extends Model
{
    use SoftDeletes;

    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class, 'kategori_id');
    }

    public function karya(): HasMany
    {
        return $this->hasMany(Karya::class, 'kategori_id');
    }

    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class, 'kategori_id');
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class, 'kategori_id');
    }
}
