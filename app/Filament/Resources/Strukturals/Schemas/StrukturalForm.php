<?php

namespace App\Filament\Resources\Strukturals\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StrukturalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Struktural')
                    ->schema([
                        Select::make('anggota_id')
                            ->label('Anggota')
                            ->relationship('anggota', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('dpk_id')
                            ->label('DPK')
                            ->relationship('dpk', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('tingkat')
                            ->options([
                                'dpc' => 'DPC',
                                'komisariat' => 'Komisariat',
                                'dpd' => 'DPD',
                                'pusat' => 'Pusat',
                            ])
                            ->default('dpc')
                            ->required(),
                        TextInput::make('jabatan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('periode')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('urutan')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
