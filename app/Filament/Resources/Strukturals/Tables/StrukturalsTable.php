<?php

namespace App\Filament\Resources\Strukturals\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class StrukturalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('anggota.nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jabatan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tingkat')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->sortable(),
                TextColumn::make('dpk.nama')
                    ->label('DPK')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('periode')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('urutan')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('tingkat')
                    ->options([
                        'dpc' => 'DPC',
                        'komisariat' => 'Komisariat',
                        'dpd' => 'DPD',
                        'pusat' => 'Pusat',
                    ]),
                SelectFilter::make('dpk_id')
                    ->label('DPK')
                    ->relationship('dpk', 'nama'),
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
            ->defaultSort('urutan', 'asc');
    }
}
