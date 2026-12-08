<?php

namespace App\Filament\Resources\SosialMedia\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SosialMediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Akun Media Sosial')
                    ->schema([
                        TextInput::make('platform')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('label')
                            ->maxLength(255),
                        TextInput::make('url')
                            ->required()
                            ->url()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('icon')
                            ->maxLength(255)
                            ->helperText('Nama ikon atau kelas ikon yang dipakai di situs.'),
                        TextInput::make('urutan')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
