<?php

namespace App\Filament\Resources\StorageAccounts\Tables;

use App\Models\AuditLog;
use App\Models\StorageAccount;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StorageAccountsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('name')
          ->label(__('Name'))
          ->searchable()
          ->sortable(),
        TextColumn::make('account_email')
          ->label(__('Email'))
          ->searchable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => $state === 'connected' ? 'success' : 'warning'),
        TextColumn::make('created_at')
          ->label(__('Created At'))
          ->dateTime()
          ->sortable(),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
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
              AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'storage_account.updated',
                'subject_type' => 'StorageAccount',
                'subject_id' => $record->id,
                'ip_address' => request()->ip(),
                'metadata' => ['name' => $record->name],
              ]);
            }),
          DeleteAction::make()
            ->before(function (DeleteAction $action, StorageAccount $record): void {
              if ($record->profileDestinations()->exists() || $record->runDestinations()->exists() || $record->uploads()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete storage account'))
                  ->body(__('This storage account is used by backup profiles or runs.'))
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
