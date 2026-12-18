<?php

namespace App\Filament\Resources\Masters\Users\Pages;

use App\Filament\Resources\Masters\Shared\Pages\MasterListRecords;
use App\Filament\Resources\Masters\Users\UserResource;

class ListUsers extends MasterListRecords
{
    protected static string $resource = UserResource::class;
}
