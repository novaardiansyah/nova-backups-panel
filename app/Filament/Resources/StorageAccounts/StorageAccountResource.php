<?php

namespace App\Filament\Resources\StorageAccounts;

use App\Enums\NavigationGroup;
use App\Filament\Resources\StorageAccounts\Pages\ListStorageAccounts;
use App\Filament\Resources\StorageAccounts\Schemas\StorageAccountForm;
use App\Filament\Resources\StorageAccounts\Schemas\StorageAccountInfolist;
use App\Filament\Resources\StorageAccounts\Tables\StorageAccountsTable;
use App\Models\StorageAccount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class StorageAccountResource extends Resource
{
  protected static ?string $model = StorageAccount::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCloud;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Infrastructure;

  protected static ?int $navigationSort = 2;

  protected static ?string $recordTitleAttribute = 'name';

  public static function getModelLabel(): string
  {
    return __('Storage Account');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Storage Accounts');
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

  public static function canCreate(): bool
  {
    return false;
  }

  public static function form(Schema $schema): Schema
  {
    return StorageAccountForm::configure($schema);
  }

  public static function infolist(Schema $schema): Schema
  {
    return StorageAccountInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return StorageAccountsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListStorageAccounts::route('/'),
    ];
  }
}
