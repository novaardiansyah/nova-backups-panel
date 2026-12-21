<?php

namespace App\Filament\Resources\Agents\Tables;

use App\Filament\Resources\Agents\AgentResource;
use App\Models\Agent;
use App\Models\AgentCredential;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Gate;

class AgentsTable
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
        TextColumn::make('hostname')
          ->label(__('Hostname'))
          ->searchable()
          ->toggleable(),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'online' => 'success',
            'offline' => 'gray',
            default => 'warning',
          })
          ->toggleable(),
        TextColumn::make('agent_version')
          ->label(__('Version'))
          ->placeholder('-')
          ->toggleable(),
        TextColumn::make('backup_schedules_count')
          ->counts('backupSchedules')
          ->label(__('Schedules'))
          ->toggleable(),
        TextColumn::make('last_seen_at')
          ->label(__('Last Seen'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder(__('Never'))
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
          EditAction::make()
            ->modalWidth(Width::Medium)
            ->mutateDataUsing(function (array $data): array {
              $data['name'] = trim((string) ($data['name'] ?? ''));

              return $data;
            }),
          Action::make('manageApiKey')
            ->label(__('API Key'))
            ->icon(Heroicon::OutlinedKey)
            ->color('warning')
            ->modalHeading(__('Manage API Key'))
            ->modalWidth(Width::Large)
            ->fillForm(function (Agent $record): array {
              $credential = AgentCredential::activeForAgent($record);

              $expiresAt = $credential?->expires_at;

              return [
                'api_key' => $credential?->token_ciphertext,
                'expires_at' => $expiresAt !== null ? Carbon::parse($expiresAt)->toDateTimeString() : null,
                ...self::installCommands($credential?->token_ciphertext),
              ];
            })
            ->schema([
              TextInput::make('api_key')
                ->label(__('API Key'))
                ->copyable(copyMessage: __('API Key copied to clipboard'))
                ->readOnly()
                ->placeholder('-'),
              TextInput::make('windows_command')
                ->label(__('Windows Install / Update Command'))
                ->copyable(copyMessage: __('Windows command copied to clipboard'))
                ->readOnly()
                ->placeholder('-'),
              TextInput::make('linux_command')
                ->label(__('Linux Install / Update Command'))
                ->copyable(copyMessage: __('Linux command copied to clipboard'))
                ->readOnly()
                ->placeholder('-'),
              DateTimePicker::make('expires_at')
                ->label(__('Expires At'))
                ->native(false)
                ->seconds(false)
                ->placeholder('-'),
            ])
            ->modalSubmitActionLabel(__('Rotate API Key'))
            ->modalCancelActionLabel(__('Close'))
            ->action(function (Action $action, Agent $record, array $data): void {
              Gate::authorize('update', $record);

              $expiresAt = ! empty($data['expires_at'])
                ? Carbon::parse((string) $data['expires_at'])
                : null;

              $apiKey = AgentCredential::issueForAgent($record, (int) $record->user_id, $expiresAt);
              $credential = AgentCredential::activeForAgent($record);
              $savedExpiresAt = $credential?->expires_at;

              $action->fillData([
                'api_key' => $apiKey,
                'expires_at' => $savedExpiresAt !== null ? Carbon::parse($savedExpiresAt)->toDateTimeString() : null,
                ...self::installCommands($apiKey),
              ]);

              Notification::make()
                ->title(__('New API Key for :name', ['name' => $record->name]))
                ->success()
                ->send();

              $action->halt();
            }),
          DeleteAction::make()
            ->before(function (DeleteAction $action, Agent $record): void {
              if ($record->backupSchedules()->exists() || $record->backupRuns()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete agent'))
                  ->body(__('This agent is linked to backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            })
            ->after(function (Agent $record): void {
            }),
          RestoreAction::make(),
          ForceDeleteAction::make()
            ->before(function (ForceDeleteAction $action, Agent $record): void {
              if ($record->backupSchedules()->withTrashed()->exists() || $record->backupRuns()->withTrashed()->exists()) {
                Notification::make()
                  ->title(__('Cannot delete agent'))
                  ->body(__('This agent is linked to backup schedules or runs.'))
                  ->danger()
                  ->send();

                $action->halt();
              }
            }),
        ]),
      ]);
  }

  /**
   * @return array{windows_command: string|null, linux_command: string|null}
   */
  private static function installCommands(?string $apiKey): array
  {
    if ($apiKey === null || $apiKey === '') {
      return [
        'windows_command' => null,
        'linux_command' => null,
      ];
    }

    $panelUrl = rtrim((string) config('app.url'), '/');
    $defaultPanelUrl = 'https://nova-backups.novaardiansyah.id';
    $isCustomPanel = $panelUrl !== '' && $panelUrl !== $defaultPanelUrl;

    $windowsPanelPrefix = $isCustomPanel ? "\$env:NOVA_BACKUPS_PANEL_URL='{$panelUrl}'; " : '';
    $linuxPanelFlag = $isCustomPanel ? " --panel-url={$panelUrl}" : '';

    return [
      'windows_command' => "powershell -NoProfile -ExecutionPolicy Bypass -Command \"\$env:NOVA_BACKUPS_API_KEY='{$apiKey}'; {$windowsPanelPrefix}irm {$panelUrl}/install-windows.ps1 | iex\"",
      'linux_command' => "curl -fsSL {$panelUrl}/install-linux.sh | sh -s -- --api-key={$apiKey}{$linuxPanelFlag}",
    ];
  }
}
