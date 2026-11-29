<?php

namespace App\Filament\Resources\StorageAccounts\Tables;

use App\Models\AuditLog;
use App\Models\StorageAccount;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StorageAccountsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('name')
          ->searchable()
          ->sortable(),
        TextColumn::make('provider')
          ->badge(),
        TextColumn::make('account_email')
          ->label('Email')
          ->searchable(),
        TextColumn::make('status')
          ->badge()
          ->color(fn (string $state): string => $state === 'connected' ? 'success' : 'warning'),
        TextColumn::make('created_at')
          ->dateTime()
          ->sortable(),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          EditAction::make(),
          DeleteAction::make()
            ->before(function (DeleteAction $action, StorageAccount $record): void {
              if ($record->profileDestinations()->exists() || $record->runDestinations()->exists() || $record->uploads()->exists()) {
                Notification::make()
                  ->title('Cannot delete storage account')
                  ->body('This storage account is used by backup profiles or runs.')
                  ->danger()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (StorageAccount $record): void {
              AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'storage_account.deleted',
                'subject_type' => 'StorageAccount',
                'subject_id' => $record->id,
                'ip_address' => request()->ip(),
                'metadata' => ['name' => $record->name],
              ]);
            }),
        ]),
      ]);
  }
}
