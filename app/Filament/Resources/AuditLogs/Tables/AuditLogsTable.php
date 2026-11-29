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
          ->badge()
          ->searchable()
          ->sortable(),
        TextColumn::make('subject_type')
          ->label('Subject')
          ->searchable(),
        TextColumn::make('user.name')
          ->label('User')
          ->default('System')
          ->searchable(),
        TextColumn::make('ip_address')
          ->label('IP Address')
          ->placeholder('-'),
        TextColumn::make('created_at')
          ->dateTime()
          ->since()
          ->sortable(),
      ])
      ->defaultSort('id', 'desc');
  }
}
