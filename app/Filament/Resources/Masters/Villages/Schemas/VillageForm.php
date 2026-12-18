<?php

namespace App\Filament\Resources\Masters\Villages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Unique;

class VillageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('district_id')
                    ->label('District')
                    ->relationship('district', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('district_id', $get('district_id'))),
                TextInput::make('village_code')
                    ->label('Village Code')
                    ->maxLength(20),
                TextInput::make('pincode')
                    ->maxLength(10),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
