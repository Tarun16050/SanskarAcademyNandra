<?php

namespace App\Filament\Resources\Masters\Countries\Pages;

use App\Filament\Resources\Masters\Countries\CountryResource;
use App\Filament\Resources\Masters\Shared\Pages\MasterCreateRecord;

class CreateCountry extends MasterCreateRecord
{
    protected static string $resource = CountryResource::class;
}
