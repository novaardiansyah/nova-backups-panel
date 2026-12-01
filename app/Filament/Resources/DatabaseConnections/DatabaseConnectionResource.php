<?php

namespace App\Filament\Resources\DatabaseConnections;

use App\Enums\NavigationGroup;
use App\Filament\Resources\DatabaseConnections\Pages\ListDatabaseConnections;
use App\Filament\Resources\DatabaseConnections\Schemas\DatabaseConnectionForm;
use App\Filament\Resources\DatabaseConnections\Schemas\DatabaseConnectionInfolist;
use App\Filament\Resources\DatabaseConnections\Tables\DatabaseConnectionsTable;
use App\Models\DatabaseConnection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class DatabaseConnectionResource extends Resource
{
  protected static ?string $model = DatabaseConnection::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCircleStack;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Infrastructure;

  protected static ?int $navigationSort = 3;

  protected static ?string $recordTitleAttribute = 'name';

  public static function getModelLabel(): string
  {
    return __('Database Connection');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Database Connections');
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
    return DatabaseConnectionForm::configure($schema);
  }

  public static function infolist(Schema $schema): Schema
  {
    return DatabaseConnectionInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return DatabaseConnectionsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListDatabaseConnections::route('/'),
    ];
  }
}
