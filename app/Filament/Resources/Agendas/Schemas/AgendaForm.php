<?php

namespace App\Filament\Resources\Agendas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use RalphJSmit\Filament\SEO\SEO;

class AgendaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Agenda')
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship(
                                name: 'kategori',
                                titleAttribute: 'nama',
                                modifyQueryUsing: fn (Builder $query) => $query->where('tipe', 'agenda'),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('alamat')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        RichEditor::make('deskripsi')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Waktu dan Status')
                    ->schema([
                        DateTimePicker::make('tanggal_mulai')
                            ->label('Tanggal mulai')
                            ->seconds(false)
                            ->nullable(),
                        DateTimePicker::make('tanggal_selesai')
                            ->label('Tanggal selesai')
                            ->seconds(false)
                            ->nullable(),
                        Select::make('status')
                            ->options([
                                'akan_datang' => 'Akan datang',
                                'berlangsung' => 'Berlangsung',
                                'selesai' => 'Selesai',
                                'dibatalkan' => 'Dibatalkan',
                            ])
                            ->default('akan_datang')
                            ->required(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('poster')
                            ->label('Poster')
                            ->collection('poster')
                            ->image()
                            ->maxSize(4096),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Pengaturan SEO (Opsional)')
                    ->schema([
                        SEO::make(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
