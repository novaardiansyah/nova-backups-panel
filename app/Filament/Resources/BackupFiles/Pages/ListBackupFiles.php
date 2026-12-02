<?php

namespace App\Filament\Resources\BackupFiles\Pages;

use App\Filament\Resources\BackupFiles\BackupFileResource;
use Filament\Resources\Pages\ListRecords;

class ListBackupFiles extends ListRecords
{
  protected static string $resource = BackupFileResource::class;
}
