<?php

namespace App\Filament\Resources\Masters\Villages\Tables;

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
use App\Models\District;
use Illuminate\Database\Eloquent\Builder;

class VillagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('village_code')
                    ->label('Village Code')
                    ->searchable(),
                TextColumn::make('pincode')
                    ->searchable(),
                TextColumn::make('subDistrict.name')
                    ->label('Sub District')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('subDistrict.district.name')
                    ->label('District')
                    ->searchable(),
                TextColumn::make('subDistrict.district.state.name')
                    ->label('State')
                    ->toggleable(),
                TextColumn::make('subDistrict.district.state.country.name')
                    ->label('Country')
                    ->toggleable(isToggledHiddenByDefault: true),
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
                SelectFilter::make('district')
                    ->label('District')
                    ->options(fn (): array => District::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable()
                    ->query(fn (Builder $query, array $data): Builder => filled($data['value'] ?? null)
                        ? $query->whereHas('subDistrict', fn (Builder $q) => $q->where('district_id', $data['value']))
                        : $query),
                SelectFilter::make('sub_district_id')
                    ->label('Sub District')
                    ->relationship('subDistrict', 'name')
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
