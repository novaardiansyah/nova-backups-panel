<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NavigationGroup: string implements HasLabel
{
  case Infrastructure = 'infrastructure';
  case Backups = 'backups';
  case Logs = 'logs';
  case Settings = 'settings';

  public function getLabel(): string
  {
    return match ($this) {
      self::Infrastructure => __('Infrastructure'),
      self::Backups => __('Backups'),
      self::Logs => __('Logs'),
      self::Settings => __('Settings'),
    };
  }
}
