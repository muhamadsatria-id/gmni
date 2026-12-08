<?php

namespace App\Filament\Resources\Pengaturans\Pages;

use App\Filament\Resources\Pengaturans\PengaturanResource;
use App\Models\Pengaturan;
use Filament\Resources\Pages\ListRecords;

class ListPengaturans extends ListRecords
{
    protected static string $resource = PengaturanResource::class;

    public function mount(): void
    {
        $record = Pengaturan::query()->first();

        if (! $record) {
            $record = Pengaturan::query()->create([
                'nama_situs' => 'GMNI Sukabumi Raya',
            ]);
        }

        $this->redirect(static::getResource()::getUrl('edit', ['record' => $record]));
    }
}
