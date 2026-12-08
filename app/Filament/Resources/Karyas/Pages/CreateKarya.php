<?php

namespace App\Filament\Resources\Karyas\Pages;

use App\Filament\Resources\Karyas\KaryaResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateKarya extends CreateRecord
{
    protected static string $resource = KaryaResource::class;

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
