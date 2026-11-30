<?php

namespace App\Filament\Resources\Offices\Pages;

use App\Filament\Resources\Offices\OfficeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
//use App\Filament\Resources\Offices\Widgets\OfficeCount;
//use App\Filament\Resources\Offices\Widgets\TotalRemainingBudget;
//use App\Filament\Resources\Offices\Widgets\TotalInitialBudget;
//use App\Filament\Resources\Offices\Widgets\TotalBudgetSpent;
use App\Filament\Resources\Offices\Widgets\OfficeStatsOverview;

class ListOffices extends ListRecords
{
    protected static string $resource = OfficeResource::class;

    protected function getHeaderActions(): array
    {
        return [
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


