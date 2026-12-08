<?php

namespace App\Filament\Resources\Beritas\Pages;

use App\Filament\Resources\Beritas\BeritaResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateBerita extends CreateRecord
{
    protected static string $resource = BeritaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $slugSource = (string) ($data['slug'] ?? $data['judul'] ?? '');
        $slug = Str::slug($slugSource);
        $data['slug'] = $slug !== '' ? $slug : Str::lower(Str::random(8));

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
