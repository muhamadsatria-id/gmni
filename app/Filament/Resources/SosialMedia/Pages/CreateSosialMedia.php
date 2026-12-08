<?php

namespace App\Filament\Resources\SosialMedia\Pages;

use App\Filament\Resources\SosialMedia\SosialMediaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSosialMedia extends CreateRecord
{
    protected static string $resource = SosialMediaResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
