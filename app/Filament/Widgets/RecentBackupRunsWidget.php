<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BackupRuns\BackupRunResource;
use App\Models\BackupRun;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentBackupRunsWidget extends TableWidget
{
  protected int|string|array $columnSpan = 1;

  public function table(Table $table): Table
  {
    $userId = auth()->id();

    return $table
      ->heading(__('Recent Backup Runs'))
      ->query(
        BackupRun::query()
          ->with(['backupSchedule:id,name', 'agent:id,name'])
          ->whereHas('backupSchedule', fn ($query) => $query->where('user_id', $userId))
          ->latest('id')
          ->limit(5),
      )
      ->columns([
        TextColumn::make('backupSchedule.name')
          ->label(__('Backup Schedule'))
          ->limit(24),
        TextColumn::make('status')
          ->label(__('Status'))
          ->badge()
          ->color(fn (string $state): string => match ($state) {
            'completed' => 'success',
            'failed' => 'danger',
            'running' => 'info',
            default => 'warning',
          }),
        TextColumn::make('started_at')
          ->label(__('Started At'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder('-'),
      ])
      ->paginated(false)
      ->emptyStateHeading(__('No Data'))
      ->emptyStateDescription(__('No backup runs have been executed yet.'))
      ->emptyStateIcon(Heroicon::OutlinedPlayCircle)
      ->recordUrl(fn (BackupRun $record): string => BackupRunResource::getUrl('index'));
  }
}
