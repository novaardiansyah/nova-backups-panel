<?php

namespace App\Filament\Widgets;

use App\Models\Agent;
use App\Models\BackupRun;
use App\Models\BackupSchedule;
use App\Models\StorageAccount;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BackupStatsOverview extends StatsOverviewWidget
{
  protected function getStats(): array
  {
    $userId = auth()->id();
    $onlineAgents = Agent::query()->where('user_id', $userId)->where('status', 'online')->count();
    $totalAgents = Agent::query()->where('user_id', $userId)->count();
    $activeSchedules = BackupSchedule::query()->where('user_id', $userId)->where('is_active', true)->count();
    $totalSchedules = BackupSchedule::query()->where('user_id', $userId)->count();
    $storageAccounts = StorageAccount::query()->where('user_id', $userId)->count();

    $recentRuns = BackupRun::query()
      ->whereHas('backupSchedule', fn ($query) => $query->where('user_id', $userId))
      ->where('started_at', '>=', now()->subDays(7))
      ->count();

    $completedRuns = BackupRun::query()
      ->whereHas('backupSchedule', fn ($query) => $query->where('user_id', $userId))
      ->where('started_at', '>=', now()->subDays(7))
      ->where('status', 'completed')
      ->count();

    $failedRuns = BackupRun::query()
      ->whereHas('backupSchedule', fn ($query) => $query->where('user_id', $userId))
      ->where('status', 'failed')
      ->count();

    $successRate = $recentRuns > 0 ? round(($completedRuns / $recentRuns) * 100) : 100;

    return [
      Stat::make(__('Agents'), (string) $totalAgents)
        ->description(__(':count online', ['count' => $onlineAgents]))
        ->descriptionIcon(Heroicon::OutlinedServerStack)
        ->descriptionColor($onlineAgents > 0 ? 'success' : 'gray'),
      Stat::make(__('Active Backup Schedules'), (string) $activeSchedules)
        ->description(__(':total total schedules', ['total' => $totalSchedules]))
        ->descriptionIcon(Heroicon::OutlinedArchiveBox)
        ->descriptionColor('primary'),
      Stat::make(__('Storage Accounts'), (string) $storageAccounts)
        ->description(__('Connected Google Drive targets'))
        ->descriptionIcon(Heroicon::OutlinedCloud)
        ->descriptionColor($storageAccounts > 0 ? 'info' : 'warning'),
      Stat::make(__('Runs (7 days)'), (string) $recentRuns)
        ->description($failedRuns > 0 ? __(':count failed total', ['count' => $failedRuns]) : __(':rate% success rate', ['rate' => $successRate]))
        ->descriptionIcon($failedRuns > 0 ? Heroicon::OutlinedExclamationTriangle : Heroicon::OutlinedCheckCircle)
        ->descriptionColor($failedRuns > 0 ? 'danger' : 'success'),
    ];
  }
}
