<?php

namespace App\Filament\Widgets;

use App\Models\Agent;
use App\Models\BackupProfile;
use App\Models\BackupRun;
use App\Models\StorageAccount;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BackupStatsOverview extends StatsOverviewWidget
{
  protected function getStats(): array
  {
    $userId = auth()->id();
    $onlineAgents = Agent::query()->where('user_id', $userId)->where('status', 'online')->count();
    $totalAgents = Agent::query()->where('user_id', $userId)->count();
    $activeProfiles = BackupProfile::query()->where('user_id', $userId)->where('is_active', true)->count();
    $storageAccounts = StorageAccount::query()->where('user_id', $userId)->count();
    $recentRuns = BackupRun::query()
      ->whereHas('backupProfile', fn ($query) => $query->where('user_id', $userId))
      ->where('started_at', '>=', now()->subDays(7))
      ->count();
    $failedRuns = BackupRun::query()
      ->whereHas('backupProfile', fn ($query) => $query->where('user_id', $userId))
      ->where('status', 'failed')
      ->count();

    return [
      Stat::make(__('Agents'), (string) $totalAgents)
        ->description(__(':count online', ['count' => $onlineAgents]))
        ->color($onlineAgents > 0 ? 'success' : 'gray'),
      Stat::make(__('Active Backup Profiles'), (string) $activeProfiles)
        ->description(__('Configured backup schedules')),
      Stat::make(__('Storage Accounts'), (string) $storageAccounts)
        ->description(__('Connected Google Drive targets')),
      Stat::make(__('Runs (7 days)'), (string) $recentRuns)
        ->description($failedRuns > 0 ? __(':count failed total', ['count' => $failedRuns]) : __('All systems nominal'))
        ->color($failedRuns > 0 ? 'danger' : 'success'),
    ];
  }
}
