<?php

namespace App\Filament\Resources\StorageAccounts\Tables;

use App\Models\StorageAccount;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class StorageAccountsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('row_index')
          ->label('#')
          ->rowIndex(),
        TextColumn::make('name')
          ->label(__('Name'))
          ->searchable()
          ->sortable()
          ->toggleable(),
        TextColumn::make('account_email')
          ->label(__('Email'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => $state === 'connected' ? 'success' : 'warning')
          ->toggleable(),
        TextColumn::make('created_at')
          ->label(__('Created At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(),
        TextColumn::make('updated_at')
          ->label(__('Updated At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('deleted_at')
          ->label(__('Deleted At'))
          ->dateTime()
          ->sinceTooltip()
          ->sortable()
          ->toggleable(isToggledHiddenByDefault: true),
      ])
      ->filters([
        TrashedFilter::make()
          ->native(false),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          ViewAction::make()
            ->slideOver()
            ->modalWidth(Width::ThreeExtraLarge),
          Action::make('reconnect')
            ->label(__('Reconnect'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->visible(fn (StorageAccount $record): bool => $record->provider === 'google_drive')
            ->url(route('client.storage-accounts.google.redirect')),
          EditAction::make()
            ->modalWidth(Width::Medium)
            ->schema([
              TextInput::make('name')
                ->label(__('Name'))
                ->required()
                ->maxLength(150),
            ])
            ->mutateDataUsing(function (array $data): array {
              $data['name'] = trim((string) ($data['name'] ?? ''));

              return $data;
            })
            ->after(function (StorageAccount $record): void {
            }),
          DeleteAction::make()
            ->before(function (DeleteAction $action, StorageAccount $record): void {
              if ($record->scheduleDestinations()->exists() || $record->runDestinations()->exists() || $record->uploads()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete storage account'))
                  ->body(__('This storage account is used by backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (StorageAccount $record): void {
            }),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, StorageAccount $record): void {
              if ($record->scheduleDestinations()->exists() || $record->runDestinations()->exists() || $record->uploads()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete storage account'))
                  ->body(__('This storage account is used by backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ]);
  }
}
