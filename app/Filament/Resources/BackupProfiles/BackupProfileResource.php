<?php

namespace App\Filament\Resources\BackupProfiles;

use App\Enums\NavigationGroup;
use App\Filament\Resources\BackupProfiles\Pages\CreateBackupProfile;
use App\Filament\Resources\BackupProfiles\Pages\EditBackupProfile;
use App\Filament\Resources\BackupProfiles\Pages\ListBackupProfiles;
use App\Filament\Resources\BackupProfiles\Schemas\BackupProfileForm;
use App\Filament\Resources\BackupProfiles\Schemas\BackupProfileInfolist;
use App\Filament\Resources\BackupProfiles\Tables\BackupProfilesTable;
use App\Models\BackupProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class BackupProfileResource extends Resource
{
  protected static ?string $model = BackupProfile::class;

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

  public static function form(Schema $schema): Schema
  {
    return BackupProfileForm::configure($schema);
  }

  public static function infolist(Schema $schema): Schema
  {
    return BackupProfileInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return BackupProfilesTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListBackupProfiles::route('/'),
      'create' => CreateBackupProfile::route('/create'),
      'edit' => EditBackupProfile::route('/{record}/edit'),
    ];
  }
}
