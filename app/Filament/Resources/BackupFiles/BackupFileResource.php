<?php

namespace App\Filament\Resources\BackupFiles;

use App\Enums\NavigationGroup;
use App\Filament\Resources\BackupFiles\Pages\ListBackupFiles;
use App\Filament\Resources\BackupFiles\Schemas\BackupFileInfolist;
use App\Filament\Resources\BackupFiles\Tables\BackupFilesTable;
use App\Models\BackupRun;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BackupFileResource extends Resource
{
  protected static ?string $model = BackupRun::class;

  protected static ?string $slug = 'backup-files';

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Backups;

  protected static ?int $navigationSort = 5;

  public static function getModelLabel(): string
  {
    return __('Backup File');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Backup Files');
  }

  /** @return Builder<Model> */
  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->where('status', 'completed')
      ->whereHas('backupSchedule', fn (Builder $query): Builder => $query->where('user_id', auth()->id()))
      ->with(['backupSchedule:id,name', 'agent:id,name', 'artifacts.uploads.storageAccount']);
  }

  public static function canCreate(): bool
  {
    return false;
  }

  public static function infolist(Schema $schema): Schema
  {
    return BackupFileInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return BackupFilesTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListBackupFiles::route('/'),
    ];
  }
}
