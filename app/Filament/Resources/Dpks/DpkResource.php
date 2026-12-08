<?php

namespace App\Filament\Resources\Dpks;

use App\Filament\Resources\Dpks\Pages\CreateDpk;
use App\Filament\Resources\Dpks\Pages\EditDpk;
use App\Filament\Resources\Dpks\Pages\ListDpks;
use App\Filament\Resources\Dpks\Schemas\DpkForm;
use App\Filament\Resources\Dpks\Tables\DpksTable;
use App\Models\Dpk;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DpkResource extends Resource
{
    protected static ?string $model = Dpk::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Organisasi';

    protected static ?string $navigationLabel = 'DPK';

    protected static ?string $modelLabel = 'DPK';

    protected static ?string $pluralModelLabel = 'DPK';

    protected static ?int $navigationSort = 30;

    public static function form(Schema $schema): Schema
    {
        return DpkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DpksTable::configure($table);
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
            'index' => ListDpks::route('/'),
            'create' => CreateDpk::route('/create'),
            'edit' => EditDpk::route('/{record}/edit'),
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
