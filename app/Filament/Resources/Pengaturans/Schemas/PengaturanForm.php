<?php

namespace App\Filament\Resources\Pengaturans\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use RalphJSmit\Filament\SEO\SEO;

class PengaturanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Situs')
                    ->schema([
                        TextInput::make('nama_situs')
                            ->label('Nama situs')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('tagline')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('judul_footer')
                            ->label('Judul footer')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('alamat_footer')
                            ->label('Alamat footer')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Kontak')
                    ->schema([
                        TextInput::make('email_kontak')
                            ->label('Email kontak')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('telepon_kontak')
                            ->label('Telepon kontak')
                            ->tel()
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Verifikasi Mesin Pencari')
                    ->schema([
                        TextInput::make('google_site_verification')
                            ->label('Google site verification')
                            ->maxLength(255),
                        TextInput::make('bing_site_verification')
                            ->label('Bing site verification')
                            ->maxLength(255),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Media Situs')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('favicon')
                            ->label('Favicon')
                            ->collection('favicon')
                            ->acceptedFileTypes([
                                'image/x-icon',
                                'image/vnd.microsoft.icon',
                                'image/png',
                                'image/svg+xml',
                            ])
                            ->maxSize(1024)
                            ->helperText('Favicon (.ico/.png/.svg). Maks. 1 MB.'),
                        SpatieMediaLibraryFileUpload::make('logo')
                            ->label('Logo')
                            ->collection('logo')
                            ->image()
                            ->imagePreviewHeight('120')
                            ->conversion('webp')
                            ->maxSize(2048)
                            ->helperText('Logo utama (PNG/JPG/WebP/SVG). Maks. 2 MB.'),
                        SpatieMediaLibraryFileUpload::make('logo_3d')
                            ->label('Logo 3D')
                            ->collection('logo_3d')
                            ->image()
                            ->imagePreviewHeight('120')
                            ->conversion('webp')
                            ->maxSize(4096)
                            ->helperText('Logo 3D (PNG/JPG/WebP). Maks. 4 MB.'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                    ->columnSpanFull(),
            ]);
    }
}
