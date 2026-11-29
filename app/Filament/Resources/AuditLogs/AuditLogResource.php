<?php

namespace App\Filament\Resources\AuditLogs;

use App\Enums\NavigationGroup;
use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Filament\Resources\AuditLogs\Tables\AuditLogsTable;
use App\Models\AuditLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class AuditLogResource extends Resource
{
  protected static ?string $model = AuditLog::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Logs;

  protected static ?int $navigationSort = 5;

  public static function getModelLabel(): string
  {
    return __('Audit Log');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Audit Logs');
  }

  public static function canCreate(): bool
  {
    return false;
  }

  /** @return Builder<Model> */
  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()
      ->where('user_id', auth()->id());
  }

  public static function table(Table $table): Table
  {
    return AuditLogsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListAuditLogs::route('/'),
    ];
  }
}
