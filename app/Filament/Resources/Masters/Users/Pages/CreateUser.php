<?php

namespace App\Filament\Resources\Masters\Users\Pages;

use App\Filament\Resources\Masters\Shared\Pages\MasterCreateRecord;
use App\Filament\Resources\Masters\Users\UserResource;

class CreateUser extends MasterCreateRecord
{
    protected static string $resource = UserResource::class;
}
