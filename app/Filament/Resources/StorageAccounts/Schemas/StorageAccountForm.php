<?php

namespace App\Filament\Resources\StorageAccounts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StorageAccountForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->components([
        TextInput::make('name')
          ->required()
          ->maxLength(150),
        TextInput::make('account_email')
          ->label('Google Account Email')
          ->disabled()
          ->dehydrated(false),
        TextInput::make('provider')
          ->disabled()
          ->dehydrated(false),
      ]);
  }
}
