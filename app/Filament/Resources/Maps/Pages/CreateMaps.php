<?php

namespace App\Filament\Resources\Maps\Pages;

use App\Filament\Resources\Maps\MapsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMaps extends CreateRecord
{
    protected static string $resource = MapsResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
