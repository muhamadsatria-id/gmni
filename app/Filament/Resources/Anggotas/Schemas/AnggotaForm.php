<?php

namespace App\Filament\Resources\Anggotas\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnggotaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Anggota')
                    ->schema([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Select::make('user_id')
                            ->label('Akun pengguna')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->unique(ignoreRecord: true)
                            ->nullable(),
                        Select::make('dpk_id')
                            ->label('DPK')
                            ->relationship('dpk', 'nama')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('no_kta')
                            ->label('Nomor KTA')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('barcode')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('no_hp')
                            ->label('Nomor HP')
                            ->tel()
                            ->maxLength(255),
                        DatePicker::make('tanggal_lahir')
                            ->label('Tanggal lahir')
                            ->maxDate(now())
                            ->nullable(),
                        Select::make('jenis_kelamin')
                            ->label('Jenis kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->nullable(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Data Kampus dan Kaderisasi')
                    ->schema([
                        TextInput::make('strata')
                            ->maxLength(255),
                        TextInput::make('kampus')
                            ->maxLength(255),
                        TextInput::make('jurusan')
                            ->maxLength(255),
                        TextInput::make('jenjang_kaderisasi')
                            ->label('Jenjang kaderisasi')
                            ->maxLength(255),
                        TextInput::make('jabatan')
                            ->maxLength(255),
                        Select::make('status_keanggotaan')
                            ->label('Status keanggotaan')
                            ->options([
                                'aktif' => 'Aktif',
                                'nonaktif' => 'Nonaktif',
                                'alumni' => 'Alumni',
                            ])
                            ->default('aktif')
                            ->required(),
                        Textarea::make('alamat')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('avatar')
                            ->label('Foto anggota')
                            ->collection('avatar')
                            ->image()
                            ->imagePreviewHeight('140')
                            ->conversion('webp')
                            ->maxSize(4096)
                            ->helperText('Foto profil anggota (JPG/PNG/WebP). Maks. 4 MB.'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                    ->columnSpanFull(),
            ]);
    }
}
