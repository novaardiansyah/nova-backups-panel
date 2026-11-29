<?php

namespace App\Filament\Resources\AuditLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AuditLogsTable
{
  public static function configure(Table $table): Table
  {
    return $table
      ->columns([
        TextColumn::make('action')
          ->label(__('Action'))
          ->badge()
          ->searchable()
          ->sortable(),
        TextColumn::make('subject_type')
          ->label(__('Subject'))
          ->searchable(),
        TextColumn::make('user.name')
          ->label(__('User'))
          ->default(__('System'))
          ->searchable(),
        TextColumn::make('ip_address')
          ->label(__('IP Address'))
          ->placeholder('-'),
        TextColumn::make('created_at')
          ->label(__('Created At'))
          ->dateTime()
          ->since()
          ->sortable(),
      ])
      ->defaultSort('id', 'desc');
  }
}
