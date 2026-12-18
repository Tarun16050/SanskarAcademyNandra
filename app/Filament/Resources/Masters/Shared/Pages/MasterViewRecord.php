<?php

namespace App\Filament\Resources\Masters\Shared\Pages;

use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Group;
use Filament\Support\Icons\Heroicon;

abstract class MasterViewRecord extends ViewRecord
{
    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')
                ->label('Back')
                ->icon(Heroicon::ArrowLeft)
                ->color('gray')
                ->url(static::getResource()::getUrl('index')),
            EditAction::make(),
        ];
    }

    public function getFormContentComponent(): Component
    {
        return Group::make([
            EmbeddedSchema::make('form'),
            Actions::make([
                Action::make('cancel')
                    ->label('Cancel')
                    ->color('gray')
                    ->url(static::getResource()::getUrl('index')),
            ])->key('view-form-actions'),
        ]);
    }
}
