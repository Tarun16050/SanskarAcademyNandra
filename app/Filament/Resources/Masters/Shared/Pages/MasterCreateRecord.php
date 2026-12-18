<?php

namespace App\Filament\Resources\Masters\Shared\Pages;

use Filament\Resources\Pages\CreateRecord;

abstract class MasterCreateRecord extends CreateRecord
{
    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
