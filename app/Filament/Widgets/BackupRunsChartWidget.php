<?php

namespace App\Filament\Widgets;

use App\Models\BackupRun;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\ChartWidget\Concerns\HasFiltersSchema;
use Illuminate\Support\Carbon;

class BackupRunsChartWidget extends ChartWidget
{
  use HasFiltersSchema;

  protected int|string|array $columnSpan = 'full';

  protected ?string $maxHeight = '320px';

  public function getHeading(): string
  {
    return __('Backup Run Statistics');
  }

  public function filtersSchema(Schema $schema): Schema
  {
    return $schema->components([
      DatePicker::make('startDate')
        ->label(__('Start Date'))
        ->default(now()->subDays(6))
        ->native(false)
        ->closeOnDateSelection(),
      DatePicker::make('endDate')
        ->label(__('End Date'))
        ->default(now())
        ->native(false)
        ->closeOnDateSelection(),
    ]);
  }

  protected function getData(): array
  {
    $userId = auth()->id();
    $startDate = Carbon::parse($this->filters['startDate'] ?? now()->subDays(6))->startOfDay();
    $endDate = Carbon::parse($this->filters['endDate'] ?? now())->endOfDay();

    $days = collect();
    $cursor = $startDate->copy();
    while ($cursor->lte($endDate)) {
      $days->push($cursor->format('Y-m-d'));
      $cursor->addDay();
    }

    $labels = $days->map(fn (string $date): string => Carbon::parse($date)->format('M j'))->all();

    $completed = $days->map(fn (string $date): int => BackupRun::query()
      ->whereHas('backupSchedule', fn ($q) => $q->where('user_id', $userId))
      ->whereDate('started_at', $date)
      ->where('status', 'completed')
      ->count())->all();

    $failed = $days->map(fn (string $date): int => BackupRun::query()
      ->whereHas('backupSchedule', fn ($q) => $q->where('user_id', $userId))
      ->whereDate('started_at', $date)
      ->where('status', 'failed')
      ->count())->all();

    if (array_sum($completed) === 0 && array_sum($failed) === 0) {
      return [];
    }

    return [
      'datasets' => [
        [
          'label' => __('Completed'),
          'data' => $completed,
          'backgroundColor' => '#10b981',
          'borderColor' => '#10b981',
        ],
        [
          'label' => __('Failed'),
          'data' => $failed,
          'backgroundColor' => '#ef4444',
          'borderColor' => '#ef4444',
        ],
      ],
      'labels' => $labels,
    ];
  }

  protected function getType(): string
  {
    return 'bar';
  }

  public function getEmptyStateHeading(): string
  {
    return __('No Data');
  }

  public function getEmptyStateDescription(): ?string
  {
    return __('No backup runs recorded in this period.');
  }

  public function getEmptyStateIcon(): string|\BackedEnum|\Illuminate\Contracts\Support\Htmlable
  {
    return Heroicon::OutlinedChartBar;
  }
}
