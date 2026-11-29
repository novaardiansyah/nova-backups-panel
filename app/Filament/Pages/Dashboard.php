<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\BackupRunsChartWidget;
use App\Filament\Widgets\BackupStatsOverview;
use App\Filament\Widgets\RecentBackupRunsWidget;
use App\Filament\Widgets\UpcomingBackupSchedulesWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
  public function getWidgets(): array
  {
    return [
      BackupStatsOverview::class,
      BackupRunsChartWidget::class,
      RecentBackupRunsWidget::class,
      UpcomingBackupSchedulesWidget::class,
    ];
  }

  public function getColumns(): int|array
  {
    return 2;
  }
}
