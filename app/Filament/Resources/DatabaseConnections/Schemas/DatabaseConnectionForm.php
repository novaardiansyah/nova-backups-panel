<?php

namespace App\Filament\Resources\DatabaseConnections\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DatabaseConnectionForm
{
  public static function configure(Schema $schema): Schema
  {
    return $schema
      ->columns(2)
      ->components([
        TextInput::make('name')
          ->label(__('Name'))
          ->required()
          ->maxLength(150),
        Select::make('driver')
          ->label(__('Driver'))
          ->options([
            'mysql' => 'MySQL / MariaDB',
            'sqlserver' => 'Microsoft SQL Server',
          ])
          ->native(false)
          ->live()
          ->default('mysql')
          ->afterStateUpdated(function (?string $state, Set $set): void {
            $set('port', $state === 'sqlserver' ? 1433 : 3306);
          })
          ->required(),
        TextInput::make('host')
          ->label(__('Host / Container Service'))
          ->placeholder('mysql-57 or host.docker.internal')
          ->required()
          ->maxLength(255),
        TextInput::make('port')
          ->label(__('Port'))
          ->numeric()
          ->integer()
          ->minValue(1)
          ->maxValue(65535)
          ->default(3306)
          ->required(),
        TextInput::make('container_name')
          ->label(__('Docker Container Name'))
          ->placeholder('mysql-57 / sqlserver-latest')
          ->maxLength(150),
        TextInput::make('username')
          ->label(__('Username'))
          ->placeholder('root / sa')
          ->required()
          ->maxLength(150),
        TextInput::make('password_ciphertext')
          ->label(__('Password'))
          ->password()
          ->revealable()
          ->required(fn (string $operation): bool => $operation === 'create')
          ->dehydrated(fn (?string $state): bool => filled($state))
          ->helperText(__('Leave blank when editing to keep existing password.'))
          ->columnSpanFull(),
        TextInput::make('mssql_backup_path')
          ->label(__('SQL Server Backup Path'))
          ->placeholder('/var/opt/mssql/backup')
          ->default('/var/opt/mssql/backup')
          ->visible(fn (Get $get): bool => $get('driver') === 'sqlserver')
          ->maxLength(500)
          ->columnSpanFull(),
      ]);
  }
}
