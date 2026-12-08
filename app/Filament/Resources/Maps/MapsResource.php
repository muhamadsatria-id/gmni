<?php

namespace App\Filament\Resources\Maps;

use App\Filament\Resources\Maps\Pages\CreateMaps;
use App\Filament\Resources\Maps\Pages\EditMaps;
use App\Filament\Resources\Maps\Pages\ListMaps;
use App\Filament\Resources\Maps\Schemas\MapsForm;
use App\Filament\Resources\Maps\Tables\MapsTable;
use App\Models\Maps;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class MapsResource extends Resource
{
    protected static ?string $model = Maps::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?string $navigationLabel = 'Peta';

    protected static ?string $modelLabel = 'Peta';

    protected static ?string $pluralModelLabel = 'Peta';

    protected static ?int $navigationSort = 40;

    public static function form(Schema $schema): Schema
    {
        return MapsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MapsTable::configure($table);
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
            'index' => ListMaps::route('/'),
            'create' => CreateMaps::route('/create'),
            'edit' => EditMaps::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
