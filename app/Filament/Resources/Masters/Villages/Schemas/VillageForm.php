<?php

namespace App\Filament\Resources\Masters\Villages\Schemas;

use App\Models\SubDistrict;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class VillageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('sub_district_id')
                    ->label('Sub District (Tehsil)')
                    ->relationship('subDistrict', 'name', modifyQueryUsing: fn (Builder $query) => $query->with('district'))
                    // Show the district too, since tehsil names can repeat across districts.
                    ->getOptionLabelFromRecordUsing(fn (SubDistrict $record): string => "{$record->name} ({$record->district?->name})")
                    ->searchable()
                    ->preload()
                    ->required(),
                // Village names can repeat inside a tehsil, so only the government code must be unique.
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('village_code')
                    ->label('Village Code')
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                TextInput::make('pincode')
                    ->maxLength(10),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
