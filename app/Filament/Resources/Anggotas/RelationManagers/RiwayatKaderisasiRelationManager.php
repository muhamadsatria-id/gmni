<?php

namespace App\Filament\Resources\Anggotas\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RiwayatKaderisasiRelationManager extends RelationManager
{
    protected static string $relationship = 'riwayatKaderisasi';

    protected static ?string $title = 'Riwayat Kaderisasi';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('jenjang')
                    ->required()
                    ->maxLength(255),
                TextInput::make('tahun')
                    ->numeric()
                    ->integer()
                    ->minValue(1900)
                    ->maxValue((int) date('Y') + 1),
                TextInput::make('penyelenggara')
                    ->maxLength(255),
                Textarea::make('keterangan')
                    ->rows(4)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('jenjang')
                    ->label('Jenjang')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tahun')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('penyelenggara')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('keterangan')
                    ->limit(60)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('tahun', 'desc');
    }
}
