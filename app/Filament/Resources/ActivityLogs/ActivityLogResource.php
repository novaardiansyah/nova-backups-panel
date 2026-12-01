<?php

namespace App\Filament\Resources\ActivityLogs;

use App\Enums\NavigationGroup;
use App\Filament\Resources\ActivityLogs\Pages\ListActivityLogs;
use App\Filament\Resources\ActivityLogs\Schemas\ActivityLogInfolist;
use App\Filament\Resources\ActivityLogs\Tables\ActivityLogsTable;
use App\Models\ActivityLog;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class ActivityLogResource extends Resource
{
  protected static ?string $model = ActivityLog::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Logs;

  protected static ?int $navigationSort = 6;

  protected static ?string $recordTitleAttribute = 'description';

  public static function getModelLabel(): string
  {
    return __('Activity Log');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Activity Logs');
  }

  public static function canCreate(): bool
  {
    return false;
  }

  /** @return Builder<Model> */
  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->where('causer_type', User::class)
      ->where('causer_id', auth()->id());
  }

  public static function infolist(Schema $schema): Schema
  {
    return ActivityLogInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return ActivityLogsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListActivityLogs::route('/'),
    ];
  }
}
