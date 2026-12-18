<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Filament\Actions\Action;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
         return [
            Action::make('back')
                ->label('Back')
                ->icon(Heroicon::ArrowLeft)
                ->color('gray')
                ->url(UserResource::getUrl('index')),
            // DeleteAction::make(),
        ];
    }
}
