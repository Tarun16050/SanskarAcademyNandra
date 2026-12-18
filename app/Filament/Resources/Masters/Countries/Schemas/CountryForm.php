<?php

namespace App\Filament\Resources\Masters\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                TextInput::make('country_code')
                    ->label('Country Code')
                    ->maxLength(20),
                TextInput::make('country_short_name')
                    ->label('Short Name')
                    ->maxLength(10),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
