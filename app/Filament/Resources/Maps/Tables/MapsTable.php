<?php

namespace App\Filament\Resources\Maps\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MapsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('lokasi')
                    ->label('Foto')
                    ->collection('lokasi')
                    ->square(),
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('dpk.nama')
                    ->label('DPK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('alamat')
                    ->limit(50)
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('lat')
                    ->label('Latitude')
                    ->numeric(decimalPlaces: 7)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('lng')
                    ->label('Longitude')
                    ->numeric(decimalPlaces: 7)
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                SelectFilter::make('dpk_id')
                    ->label('DPK')
                    ->relationship('dpk', 'nama'),
                TernaryFilter::make('is_active')
                    ->label('Status aktif'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('nama', 'asc');
    }
}
