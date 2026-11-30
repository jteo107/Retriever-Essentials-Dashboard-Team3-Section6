<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Imports\EventImporter;
use App\Filament\Resources\Events\EventResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListEvents extends ListRecords
{
    protected static string $resource = EventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(EventImporter::class),
            CreateAction::make(),
        ];
    }
}