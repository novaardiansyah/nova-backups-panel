<?php

namespace App\Filament\Resources\BackupProfiles\Tables;

use App\Models\AuditLog;
use App\Models\BackupProfile;
use App\Services\BackupRunOrchestrator;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BackupProfilesTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('name')
          ->searchable()
          ->sortable(),
        TextColumn::make('agent.name')
          ->label('Agent')
          ->searchable(),
        IconColumn::make('is_active')
          ->label('Active')
          ->boolean(),
        TextColumn::make('sources_count')
          ->counts('sources')
          ->label('Sources'),
        TextColumn::make('destinations_count')
          ->counts('destinations')
          ->label('Destinations'),
        TextColumn::make('created_at')
          ->dateTime()
          ->since(),
      ])
      ->defaultSort('id', 'desc')
      ->recordActions([
        ActionGroup::make([
          Action::make('runNow')
            ->label('Run Now')
            ->icon(Heroicon::OutlinedPlay)
            ->color('success')
            ->requiresConfirmation()
            ->action(function (BackupProfile $record): void {
              $userId = auth()->id();
              app(BackupRunOrchestrator::class)->dispatch($record, 'manual', is_numeric($userId) ? (int) $userId : null, request()->ip());

              Notification::make()
                ->title("Backup run queued for {$record->name}")
                ->success()
                ->send();
            }),
          EditAction::make(),
          DeleteAction::make()
            ->before(function (DeleteAction $action, BackupProfile $record): void {
              if ($record->runs()->exists()) {
                $record->update(['is_active' => false]);

                AuditLog::create([
                  'user_id' => auth()->id(),
                  'action' => 'backup_profile.deactivated',
                  'subject_type' => 'BackupProfile',
                  'subject_id' => $record->id,
                  'ip_address' => request()->ip(),
                ]);

                Notification::make()
                  ->title('Backup profile deactivated')
                  ->body("{$record->name} has run history and was deactivated instead of deleted.")
                  ->warning()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (BackupProfile $record): void {
              AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'backup_profile.deleted',
                'subject_type' => 'BackupProfile',
                'subject_id' => $record->id,
                'ip_address' => request()->ip(),
                'metadata' => ['name' => $record->name],
              ]);
            }),
        ]),
      ]);
  }
}
