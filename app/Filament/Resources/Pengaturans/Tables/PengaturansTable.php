<?php

namespace App\Filament\Resources\Pengaturans\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PengaturansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('logo')
                    ->label('Logo')
                    ->collection('logo')
                    ->square(),
                TextColumn::make('nama_situs')
                    ->label('Nama situs')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('tagline')
                    ->searchable()
                    ->limit(50),
                TextColumn::make('email_kontak')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('telepon_kontak')
                    ->label('Telepon')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('nama_situs', 'asc');
    }
}
