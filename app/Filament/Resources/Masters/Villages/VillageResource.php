<?php

namespace App\Filament\Resources\Masters\Villages;

use App\Filament\Resources\Masters\Villages\Pages\CreateVillage;
use App\Filament\Resources\Masters\Villages\Pages\EditVillage;
use App\Filament\Resources\Masters\Villages\Pages\ListVillages;
use App\Filament\Resources\Masters\Villages\Pages\ViewVillage;
use App\Filament\Resources\Masters\Villages\Schemas\VillageForm;
use App\Filament\Resources\Masters\Villages\Tables\VillagesTable;
use App\Models\Village;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class VillageResource extends Resource
{
    protected static ?string $model = Village::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static string|UnitEnum|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Village List';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return VillageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillagesTable::configure($table);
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
            'index' => ListVillages::route('/'),
            'create' => CreateVillage::route('/create'),
            'view' => ViewVillage::route('/{record}'),
            'edit' => EditVillage::route('/{record}/edit'),
        ];
    }
}
