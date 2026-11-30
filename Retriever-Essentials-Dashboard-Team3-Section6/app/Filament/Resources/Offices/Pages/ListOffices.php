<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Imports\OfficeImporter;
use App\Filament\Resources\Offices\OfficeResource;
use App\Filament\Resources\Offices\Widgets\OfficeStatsOverview;
use Filament\Actions\CreateAction;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;
//use App\Filament\Resources\Offices\Widgets\OfficeCount;
//use App\Filament\Resources\Offices\Widgets\TotalRemainingBudget;
//use App\Filament\Resources\Offices\Widgets\TotalInitialBudget;
//use App\Filament\Resources\Offices\Widgets\TotalBudgetSpent;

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

    protected function getHeaderWidgets(): array
    {
        return [
            //OfficeCount::class,
            //TotalRemainingBudget::class,
            //TotalInitialBudget::class,
            //TotalBudgetSpent::class,
            OfficeStatsOverview::class,
        ];
    }
}