<?php

namespace App\Filament\Resources\Agents;

use App\Enums\NavigationGroup;
use App\Filament\Resources\Agents\Pages\ListAgents;
use App\Filament\Resources\Agents\Schemas\AgentForm;
use App\Filament\Resources\Agents\Schemas\AgentInfolist;
use App\Filament\Resources\Agents\Tables\AgentsTable;
use App\Models\Agent;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class AgentResource extends Resource
{
  protected static ?string $model = Agent::class;

  protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedServerStack;

  protected static string|UnitEnum|null $navigationGroup = NavigationGroup::Infrastructure;

  protected static ?int $navigationSort = 1;

  protected static ?string $recordTitleAttribute = 'name';

  public static function getModelLabel(): string
  {
    return __('Agent');
  }

  public static function getPluralModelLabel(): string
  {
    return __('Agents');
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
    return AgentForm::configure($schema);
  }

  public static function infolist(Schema $schema): Schema
  {
    return AgentInfolist::configure($schema);
  }

  public static function table(Table $table): Table
  {
    return AgentsTable::configure($table);
  }

  public static function getPages(): array
  {
    return [
      'index' => ListAgents::route('/'),
    ];
  }

  public static function notifyApiKey(Agent $record, string $title, ?string $body = null): void
  {
    Notification::make()
      ->title($title)
      ->body($body ?? __('Use Manage API Key to view or copy the key.'))
      ->success()
      ->send();
  }
}
