<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Imports\OfficeImporter;
use App\Filament\Resources\Offices\OfficeResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListOffices extends ListRecords
{
    protected static string $resource = OfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(OfficeImporter::class),
            CreateAction::make(),
        ];
    }
}