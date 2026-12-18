<?php

namespace App\Filament\Resources\Masters\Countries\Pages;

use App\Filament\Resources\Masters\Countries\CountryResource;
use App\Filament\Resources\Masters\Shared\Pages\MasterListRecords;

class ListCountries extends MasterListRecords
{
    protected static string $resource = CountryResource::class;
}
