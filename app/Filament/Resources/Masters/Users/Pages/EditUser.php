<?php

namespace App\Filament\Resources\Masters\Users\Pages;

use App\Filament\Resources\Masters\Shared\Pages\MasterEditRecord;
use App\Filament\Resources\Masters\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\RestoreAction;
use Filament\Support\Icons\Heroicon;

class EditUser extends MasterEditRecord
{
    protected static string $resource = UserResource::class;

    // Users keep their own header: Back + Restore, no Delete on the edit page.
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon(Heroicon::ArrowLeft)
                ->color('gray')
                ->url(UserResource::getUrl('index')),
            RestoreAction::make(),
        ];
    }
}
