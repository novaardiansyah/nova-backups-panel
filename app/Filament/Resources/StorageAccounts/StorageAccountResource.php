<?php

namespace App\Filament\Resources\StorageAccounts;

use App\Filament\Resources\StorageAccounts\Pages\EditStorageAccount;
use App\Filament\Resources\StorageAccounts\Pages\ListStorageAccounts;
use App\Filament\Resources\StorageAccounts\Schemas\StorageAccountForm;
use App\Filament\Resources\StorageAccounts\Tables\StorageAccountsTable;
use App\Models\StorageAccount;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StorageAccountResource extends Resource
{
  protected static ?string $model = StorageAccount::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCloud;

  protected static string|UnitEnum|null $navigationGroup = 'Infrastructure';

  protected static ?int $navigationSort = 2;

  protected static ?string $recordTitleAttribute = 'name';

  public static function canCreate(): bool
  {
    return false;
  }

  public static function form(Schema $schema): Schema
  {
    return StorageAccountForm::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return StorageAccountsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListStorageAccounts::route('/'),
      'edit' => EditStorageAccount::route('/{record}/edit'),
    ];
  }
}
