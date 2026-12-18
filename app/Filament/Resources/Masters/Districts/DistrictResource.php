<?php

namespace App\Filament\Resources\Masters\Districts;

use App\Filament\Resources\Masters\Districts\Pages\CreateDistrict;
use App\Filament\Resources\Masters\Districts\Pages\EditDistrict;
use App\Filament\Resources\Masters\Districts\Pages\ListDistricts;
use App\Filament\Resources\Masters\Districts\Pages\ViewDistrict;
use App\Filament\Resources\Masters\Districts\Schemas\DistrictForm;
use App\Filament\Resources\Masters\Districts\Tables\DistrictsTable;
use App\Models\District;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DistrictResource extends Resource
{
    protected static ?string $model = District::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'District List';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return DistrictForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DistrictsTable::configure($table);
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDistricts::route('/'),
            'create' => CreateDistrict::route('/create'),
            'view' => ViewDistrict::route('/{record}'),
            'edit' => EditDistrict::route('/{record}/edit'),
        ];
    }
}
