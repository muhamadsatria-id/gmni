<?php

namespace App\Filament\Resources\Dpks\Pages;

use App\Filament\Resources\Dpks\DpkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDpks extends ListRecords
{
    protected static string $resource = DpkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
