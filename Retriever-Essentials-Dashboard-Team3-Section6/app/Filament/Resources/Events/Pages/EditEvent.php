<?php

namespace App\Filament\Resources\Events\Pages;

use App\Filament\Resources\Events\EventResource;
use App\Models\StudentOrg;
use Filament\Resources\Pages\EditRecord;

class EditEvent extends EditRecord
{
    protected static string $resource = EventResource::class;

    protected float $oldCost = 0;
    protected ?int $oldStudentOrgId = null;

    protected function beforeSave(): void
    {
        $this->oldCost = (float) $this->record->cost;
        $this->oldStudentOrgId = $this->record->student_org_id;
    }

    protected function afterSave(): void
    {
        $event = $this->record;

        $newCost = (float) $event->cost;
        $newStudentOrgId = $event->student_org_id;

        if ($this->oldStudentOrgId === $newStudentOrgId) {

            if (!$newStudentOrgId) {
                return;
            }

            $studentOrg = StudentOrg::find($newStudentOrgId);

            $difference = $newCost - $this->oldCost;

            $studentOrg->spent =
                (float) $studentOrg->spent + $difference;

            $studentOrg->remaining_budget =
                (float) $studentOrg->budget - (float) $studentOrg->spent;

            $studentOrg->save();

            return;
        }


        if ($this->oldStudentOrgId) {
            $oldOrg = StudentOrg::find($this->oldStudentOrgId);

            if ($oldOrg) {
                $oldOrg->spent =
                    (float) $oldOrg->spent - $this->oldCost;

                $oldOrg->remaining_budget =
                    (float) $oldOrg->budget - (float) $oldOrg->spent;

                $oldOrg->save();
            }
        }

        if ($newStudentOrgId) {
            $newOrg = StudentOrg::find($newStudentOrgId);

            if ($newOrg) {
                $newOrg->spent =
                    (float) $newOrg->spent + $newCost;

                $newOrg->remaining_budget =
                    (float) $newOrg->budget - (float) $newOrg->spent;

                $newOrg->save();
            }
        }
    }

    protected float $deletedCost = 0;
    protected ?int $deletedStudentOrgId = null;

    protected function beforeDelete(): void
    {
        $this->deletedCost = (float) $this->record->cost;
        $this->deletedStudentOrgId = $this->record->student_org_id;
    }

    protected function afterDelete(): void
    {
        if (!$this->deletedStudentOrgId) {
            return;
        }

        $studentOrg = StudentOrg::find($this->deletedStudentOrgId);

        if (!$studentOrg) {
            return;
        }

        $studentOrg->spent =
            max(0, (float) $studentOrg->spent - $this->deletedCost);

        $studentOrg->remaining_budget =
            (float) $studentOrg->budget - (float) $studentOrg->spent;

        $studentOrg->save();
    }
}
