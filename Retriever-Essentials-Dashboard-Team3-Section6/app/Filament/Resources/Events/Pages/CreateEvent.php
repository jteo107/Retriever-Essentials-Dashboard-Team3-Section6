<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEvent extends CreateRecord
{
    protected static string $resource = EventResource::class;

    protected function afterCreate(): void
    {
        $event = $this->record;

        if (!$event->student_org_id) {
            return;
        }

        $studentOrg = $event->studentOrg;

        $studentOrg->spent =
            (float) $studentOrg->spent + (float) $event->cost;

        $studentOrg->remaining_budget =
            (float) $studentOrg->budget - (float) $studentOrg->spent;

        $studentOrg->save();
    }
}
