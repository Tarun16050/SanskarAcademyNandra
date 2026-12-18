<?php

namespace App\Filament\Resources\Masters\SubDistricts;

use App\Filament\Resources\Masters\SubDistricts\Pages\CreateSubDistrict;
use App\Filament\Resources\Masters\SubDistricts\Pages\EditSubDistrict;
use App\Filament\Resources\Masters\SubDistricts\Pages\ListSubDistricts;
use App\Filament\Resources\Masters\SubDistricts\Pages\ViewSubDistrict;
use App\Filament\Resources\Masters\SubDistricts\Schemas\SubDistrictForm;
use App\Filament\Resources\Masters\SubDistricts\Tables\SubDistrictsTable;
use App\Models\SubDistrict;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class SubDistrictResource extends Resource
{
    protected static ?string $model = SubDistrict::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Sub District List';

    protected static ?string $modelLabel = 'Sub District';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return SubDistrictForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SubDistrictsTable::configure($table);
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
            'index' => ListSubDistricts::route('/'),
            'create' => CreateSubDistrict::route('/create'),
            'view' => ViewSubDistrict::route('/{record}'),
            'edit' => EditSubDistrict::route('/{record}/edit'),
        ];
    }
}
