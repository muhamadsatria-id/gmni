<?php

namespace App\Filament\Resources\Galeris\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Galeri')
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship(
                                name: 'kategori',
                                titleAttribute: 'nama',
                                modifyQueryUsing: fn (Builder $query) => $query->where('tipe', 'galeri'),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Select::make('agenda_id')
                            ->label('Agenda terkait')
                            ->relationship('agenda', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        DatePicker::make('tanggal_kegiatan')
                            ->label('Tanggal kegiatan'),
                        Textarea::make('deskripsi')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('galeri')
                            ->label('Foto galeri')
                            ->collection('galeri')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->imagePreviewHeight('120')
                            ->panelLayout('grid')
                            ->conversion('webp')
                            ->maxSize(5120)
                            ->helperText('Upload beberapa foto sekaligus (JPG/PNG/WebP). Maks. 5 MB per foto.')
                            ->columnSpanFull(),
                    ])
                    ->columns(['default' => 1, 'md' => 2, 'xl' => 4])
                    ->columnSpanFull(),
            ]);
    }
}
