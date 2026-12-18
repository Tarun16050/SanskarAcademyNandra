<?php

namespace App\Filament\Resources\Masters\States\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Validation\Rules\Unique;

class StateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->label('Country')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true, modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('country_id', $get('country_id'))),
                TextInput::make('state_code')
                    ->label('State Code')
                    ->maxLength(20),
                TextInput::make('state_short_name')
                    ->label('Short Name')
                    ->maxLength(10),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
