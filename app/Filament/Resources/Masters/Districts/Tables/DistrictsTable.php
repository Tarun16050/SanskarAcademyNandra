<?php

namespace App\Filament\Resources\Masters\Districts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class DistrictsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('district_code')
                    ->label('District Code')
                    ->searchable(),
                TextColumn::make('state.name')
                    ->label('State')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('state.country.name')
                    ->label('Country')
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
                SelectFilter::make('state_id')
                    ->label('State')
                    ->relationship('state', 'name')
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->recordActions([
                ViewAction::make()->iconButton()->tooltip(fn ($action) => $action->getLabel()),
                EditAction::make()->iconButton()->tooltip(fn ($action) => $action->getLabel()),
                DeleteAction::make()->iconButton()->tooltip(fn ($action) => $action->getLabel()),
                ForceDeleteAction::make()->iconButton()->tooltip(fn ($action) => $action->getLabel()),
                RestoreAction::make()->iconButton()->tooltip(fn ($action) => $action->getLabel()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
