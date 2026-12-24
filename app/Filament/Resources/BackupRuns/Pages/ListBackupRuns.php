<?php

namespace App\Filament\Resources\BackupRuns\Pages;

use App\Filament\Resources\BackupRuns\BackupRunResource;
use App\Models\BackupRun;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBackupRuns extends ListRecords
{
  protected static string $resource = BackupRunResource::class;

  /** @return array<string, Tab> */
  public function getTabs(): array
  {
    $counts = BackupRun::query()
      ->whereHas('backupSchedule', fn (Builder $query): Builder => $query->where('user_id', auth()->id()))
      ->selectRaw('status, count(*) as aggregate')
      ->groupBy('status')
      ->pluck('aggregate', 'status');

    return [
      'all' => Tab::make(__('All'))
        ->badge((int) $counts->sum()),
      'pending' => Tab::make(__('Pending'))
        ->badge((int) ($counts['pending'] ?? 0))
        ->badgeColor('warning')
        ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'pending')),
      'running' => Tab::make(__('Running'))
        ->badge((int) ($counts['running'] ?? 0))
        ->badgeColor('info')
        ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'running')),
      'completed' => Tab::make(__('Completed'))
        ->badge((int) ($counts['completed'] ?? 0))
        ->badgeColor('success')
        ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'completed')),
      'failed' => Tab::make(__('Failed'))
        ->badge((int) ($counts['failed'] ?? 0))
        ->badgeColor('danger')
        ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', 'failed')),
    ];
  }

  protected function getHeaderActions(): array
  {
    return [
      CreateAction::make(),
    ];
  }
}
