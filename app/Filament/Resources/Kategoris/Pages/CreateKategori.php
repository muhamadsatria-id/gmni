<?php

namespace App\Filament\Resources\Kategoris\Pages;

use App\Filament\Resources\Kategoris\KategoriResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateKategori extends CreateRecord
{
    protected static string $resource = KategoriResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $slugSource = (string) ($data['slug'] ?? $data['nama'] ?? '');
        $slug = Str::slug($slugSource);
        $data['slug'] = $slug !== '' ? $slug : Str::lower(Str::random(8));

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
