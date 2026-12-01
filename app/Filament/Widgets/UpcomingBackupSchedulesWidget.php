<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BackupProfiles\BackupProfileResource;
use App\Models\BackupSchedule;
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
        BackupSchedule::query()
          ->with(['backupProfile:id,name'])
          ->where('is_enabled', true)
          ->whereHas('backupProfile', fn ($query) => $query->where('user_id', $userId))
          ->orderBy('next_run_at')
          ->limit(5),
      )
      ->columns([
        TextColumn::make('backupProfile.name')
          ->label(__('Backup Profile'))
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
      ->recordUrl(fn (BackupSchedule $record): ?string => $record->backupProfile
        ? BackupProfileResource::getUrl('edit', ['record' => $record->backupProfile])
        : null);
  }
}
