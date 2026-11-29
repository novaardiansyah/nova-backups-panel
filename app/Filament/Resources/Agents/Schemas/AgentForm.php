<?php

namespace App\Filament\Resources\Agents\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AgentForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        TextInput::make('name')
          ->label(__('Name'))
          ->required()
          ->maxLength(150),
        TextInput::make('hostname')
          ->label(__('Hostname'))
          ->placeholder(__('Auto-detected on first heartbeat'))
          ->maxLength(255),
      ]);
  }
}
