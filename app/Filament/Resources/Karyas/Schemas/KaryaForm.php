<?php

namespace App\Filament\Resources\Karyas\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use RalphJSmit\Filament\SEO\SEO;

class KaryaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Karya')
                    ->schema([
                        TextInput::make('judul')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->hidden()
                            ->dehydrated()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship(
                                name: 'kategori',
                                titleAttribute: 'nama',
                                modifyQueryUsing: fn (Builder $query) => $query->where('tipe', 'karya'),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('penulis_nama')
                            ->label('Nama penulis')
                            ->maxLength(255),
                        Select::make('user_id')
                            ->label('Akun penulis')
                            ->relationship('user', 'name')
                            ->default(fn () => auth()->id())
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('kata_kunci')
                            ->label('Kata kunci')
                            ->maxLength(255)
                            ->helperText('Pisahkan kata kunci dengan koma.')
                            ->columnSpanFull(),
                        Textarea::make('abstrak')
                            ->rows(5)
                            ->columnSpanFull(),
                        RichEditor::make('isi')
                            ->columnSpanFull(),
                        Textarea::make('dapus')
                            ->label('Daftar pustaka')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Publikasi')
                    ->schema([
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Terbit',
                                'archived' => 'Arsip',
                            ])
                            ->default('published')
                            ->required()
                            ->helperText('Pilih "Terbit" agar karya tampil di halaman publik. Status "Draft"/"Arsip" tidak ditampilkan.'),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal terbit')
                            ->seconds(false)
                            ->default(now())
                            ->helperText('Kosongkan atau isi waktu sekarang/lampau agar langsung tayang. Jika diisi waktu masa depan, karya baru tampil setelah waktu tersebut.')
                            ->nullable(),
                        Toggle::make('is_public_download')
                            ->label('Akses unduh dokumen')
                            ->onIcon('heroicon-m-globe-alt')
                            ->offIcon('heroicon-m-lock-closed')
                            ->onColor('success')
                            ->offColor('warning')
                            ->helperText('Aktif = dokumen dapat dibuka/diunduh publik. Nonaktif = hanya anggota/pengurus/admin yang login yang dapat mengunduh.')
                            ->default(true),
                    ])
                    ->columns(['default' => 1, 'md' => 3])
                    ->columnSpanFull(),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('cover')
                            ->label('Sampul')
                            ->collection('cover')
                            ->image()
                            ->imagePreviewHeight('140')
                            ->conversion('webp')
                            ->maxSize(4096)
                            ->helperText('Gambar sampul (JPG/PNG/WebP). Maks. 4 MB.'),
                        SpatieMediaLibraryFileUpload::make('dokumen')
                            ->label('Dokumen PDF')
                            ->collection('dokumen')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(20480)
                            ->helperText('File PDF karya ilmiah. Maks. 20 MB.'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2])
                    ->columnSpanFull(),
            ]);
    }
}
