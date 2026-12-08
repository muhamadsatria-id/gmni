<?php

namespace App\Filament\Resources\Beritas\Schemas;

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

class BeritaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Berita')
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
                                modifyQueryUsing: fn (Builder $query) => $query->where('tipe', 'berita'),
                            )
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('kata_kunci')
                            ->label('Kata kunci')
                            ->maxLength(255)
                            ->helperText('Pisahkan kata kunci dengan koma.')
                            ->columnSpanFull(),
                        RichEditor::make('isi')
                            ->required()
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
                            ->helperText('Pilih "Terbit" agar berita tampil di halaman publik. Status "Draft"/"Arsip" tidak ditampilkan.'),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal terbit')
                            ->seconds(false)
                            ->default(now())
                            ->helperText('Kosongkan atau isi waktu sekarang/lampau agar langsung tayang. Jika diisi waktu masa depan, berita baru tampil setelah waktu tersebut.')
                            ->nullable(),
                        Select::make('user_id')
                            ->label('Penulis')
                            ->relationship('user', 'name')
                            ->default(fn () => auth()->id())
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        TextInput::make('views')
                            ->label('Jumlah tayangan')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
                Section::make('Media')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('thumbnail')
                            ->label('Gambar utama')
                            ->collection('thumbnail')
                            ->image()
                            ->imagePreviewHeight('140')
                            ->conversion('webp')
                            ->maxSize(4096)
                            ->helperText('Gambar utama (JPG/PNG/WebP). Maks. 4 MB.'),
                        SpatieMediaLibraryFileUpload::make('gambar')
                            ->label('Gambar tambahan')
                            ->collection('gambar')
                            ->multiple()
                            ->reorderable()
                            ->image()
                            ->imagePreviewHeight('120')
                            ->conversion('webp')
                            ->maxSize(4096)
                            ->helperText('Gambar pendukung, bisa lebih dari satu. Maks. 4 MB per file.'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2])
                    ->columnSpanFull(),
            ]);
    }
}
