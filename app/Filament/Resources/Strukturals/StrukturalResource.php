<?php

namespace App\Filament\Resources\Strukturals;

use App\Filament\Resources\Strukturals\Pages\CreateStruktural;
use App\Filament\Resources\Strukturals\Pages\EditStruktural;
use App\Filament\Resources\Strukturals\Pages\ListStrukturals;
use App\Filament\Resources\Strukturals\Schemas\StrukturalForm;
use App\Filament\Resources\Strukturals\Tables\StrukturalsTable;
use App\Models\Struktural;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class StrukturalResource extends Resource
{
    protected static ?string $model = Struktural::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?string $navigationLabel = 'Struktural';

    protected static ?string $modelLabel = 'Struktural';

    protected static ?string $pluralModelLabel = 'Struktural';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return StrukturalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StrukturalsTable::configure($table);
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
            'index' => ListStrukturals::route('/'),
            'create' => CreateStruktural::route('/create'),
            'edit' => EditStruktural::route('/{record}/edit'),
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
