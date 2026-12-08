<?php

namespace App\Filament\Resources\SosialMedia;

use App\Filament\Resources\SosialMedia\Pages\CreateSosialMedia;
use App\Filament\Resources\SosialMedia\Pages\EditSosialMedia;
use App\Filament\Resources\SosialMedia\Pages\ListSosialMedia;
use App\Filament\Resources\SosialMedia\Schemas\SosialMediaForm;
use App\Filament\Resources\SosialMedia\Tables\SosialMediaTable;
use App\Models\SosialMedia;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SosialMediaResource extends Resource
{
    protected static ?string $model = SosialMedia::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShare;

    protected static string|UnitEnum|null $navigationGroup = 'Situs';

    protected static ?string $navigationLabel = 'Media Sosial';

    protected static ?string $modelLabel = 'Media Sosial';

    protected static ?string $pluralModelLabel = 'Media Sosial';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return SosialMediaForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SosialMediaTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSosialMedia::route('/'),
            'create' => CreateSosialMedia::route('/create'),
            'edit' => EditSosialMedia::route('/{record}/edit'),
        ];
    }
}
