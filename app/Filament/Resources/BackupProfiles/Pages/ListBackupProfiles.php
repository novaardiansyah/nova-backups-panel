<?php

namespace App\Filament\Resources\BackupProfiles\Pages;

use App\Filament\Resources\BackupProfiles\BackupProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBackupProfiles extends ListRecords
{
    protected static string $resource = BackupProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
