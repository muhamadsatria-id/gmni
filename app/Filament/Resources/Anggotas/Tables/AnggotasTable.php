<?php

namespace App\Filament\Resources\Anggotas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AnggotasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('avatar')
                    ->label('Foto')
                    ->collection('avatar')
                    ->circular(),
                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_kta')
                    ->label('Nomor KTA')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('dpk.nama')
                    ->label('DPK')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kampus')
                    ->label('Kampus')
                    ->searchable()
                    ->limit(40)
                    ->toggleable(),
                TextColumn::make('jenjang_kaderisasi')
                    ->label('Kaderisasi')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('no_hp')
                    ->label('Nomor HP')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('status_keanggotaan')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'nonaktif' => 'gray',
                        'alumni' => 'info',
                        default => 'warning',
                    })
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('dpk_id')
                    ->label('DPK')
                    ->relationship('dpk', 'nama'),
                SelectFilter::make('status_keanggotaan')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Aktif',
                        'nonaktif' => 'Nonaktif',
                        'alumni' => 'Alumni',
                    ]),
                SelectFilter::make('jenis_kelamin')
                    ->label('Jenis kelamin')
                    ->options([
                        'L' => 'Laki-laki',
                        'P' => 'Perempuan',
                    ]),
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
