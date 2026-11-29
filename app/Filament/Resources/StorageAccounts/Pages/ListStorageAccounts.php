<?php

namespace App\Filament\Resources\StorageAccounts\Pages;

use App\Filament\Resources\StorageAccounts\StorageAccountResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListStorageAccounts extends ListRecords
{
  protected static string $resource = StorageAccountResource::class;

  protected function getHeaderActions(): array
  {
    return [
      Action::make('connectGoogleDrive')
        ->label(__('Connect Google Drive'))
        ->icon(Heroicon::OutlinedLink)
        ->url(route('client.storage-accounts.google.redirect')),
    ];
  }
}
