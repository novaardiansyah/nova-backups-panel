<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BackupSchedules\BackupScheduleResource;
use App\Models\BackupScheduleRule;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UpcomingBackupSchedulesWidget extends TableWidget
{
  protected int|string|array $columnSpan = 1;

  public function table(Table $table): Table
  {
    $userId = auth()->id();

    return $table
      ->heading(__('Upcoming Schedules'))
      ->query(
        BackupScheduleRule::query()
          ->with(['backupSchedule:id,name'])
          ->where('is_enabled', true)
          ->whereHas('backupSchedule', fn ($query) => $query->where('user_id', $userId))
          ->orderBy('next_run_at')
          ->limit(5),
      )
      ->columns([
        TextColumn::make('backupSchedule.name')
          ->label(__('Backup Schedule'))
          ->limit(24),
        TextColumn::make('schedule_type')
          ->label(__('Schedule Type'))
          ->badge()
          ->formatStateUsing(fn (string $state): string => ucfirst($state)),
        TextColumn::make('next_run_at')
          ->label(__('Next Run'))
          ->dateTime()
          ->sinceTooltip()
          ->placeholder('-'),
      ])
      ->paginated(false)
      ->emptyStateHeading(__('No Data'))
      ->emptyStateDescription(__('No upcoming backup schedules configured.'))
      ->emptyStateIcon(Heroicon::OutlinedCalendarDays)
      ->recordUrl(fn (BackupScheduleRule $record): ?string => $record->backupSchedule
        ? BackupScheduleResource::getUrl('edit', ['record' => $record->backupSchedule])
        : null);
  }
}
