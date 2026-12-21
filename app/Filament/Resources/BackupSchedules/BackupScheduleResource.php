<?php

namespace App\Filament\Resources\BackupSchedules;

use App\Enums\NavigationGroup;
use App\Filament\Resources\BackupSchedules\Pages\CreateBackupSchedule;
use App\Filament\Resources\BackupSchedules\Pages\EditBackupSchedule;
use App\Filament\Resources\BackupSchedules\Pages\ListBackupSchedules;
use App\Filament\Resources\BackupSchedules\Schemas\BackupScheduleForm;
use App\Filament\Resources\BackupSchedules\Schemas\BackupScheduleInfolist;
use App\Filament\Resources\BackupSchedules\Tables\BackupSchedulesTable;
use App\Models\BackupSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class BackupScheduleResource extends Resource
{
  protected static ?string $model = BackupSchedule::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Backups;

  protected static ?int $navigationSort = 3;

  protected static ?string $recordTitleAttribute = 'name';

  public static function getModelLabel(): string
  {
    return __('Backup Schedule');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Backup Schedules');
  }

  /** @return Builder<Model> */
  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->where('user_id', auth()->id())
      ->withoutGlobalScopes([
        SoftDeletingScope::class,
      ]);
  }

  /** @return Builder<Model> */
  public static function getRecordRouteBindingEloquentQuery(): Builder
  {
    return parent::getRecordRouteBindingEloquentQuery()
      ->where('user_id', auth()->id())
      ->withoutGlobalScopes([
        SoftDeletingScope::class,
      ]);
  }

  public static function form(Schema $schema): Schema
  {
    return BackupScheduleForm::configure($schema);
  }

  public static function infolist(Schema $schema): Schema
  {
    return BackupScheduleInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return BackupSchedulesTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListBackupSchedules::route('/'),
      'create' => CreateBackupSchedule::route('/create'),
      'edit' => EditBackupSchedule::route('/{record}/edit'),
    ];
  }
}
