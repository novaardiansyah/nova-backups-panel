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
          ->label(__('Name'))
          ->required()
          ->maxLength(150),
        TextInput::make('account_email')
          ->label(__('Google Account Email'))
          ->disabled()
          ->dehydrated(false),
        TextInput::make('provider')
          ->label(__('Provider'))
          ->disabled()
          ->dehydrated(false),
      ]);
  }
}
