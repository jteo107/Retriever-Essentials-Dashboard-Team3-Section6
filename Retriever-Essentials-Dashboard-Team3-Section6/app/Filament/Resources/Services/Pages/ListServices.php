<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Imports\ServiceImporter;
use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListServices extends ListRecords
{
    protected static string $resource = ServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(ServiceImporter::class),
            CreateAction::make(),
        ];
    }
}