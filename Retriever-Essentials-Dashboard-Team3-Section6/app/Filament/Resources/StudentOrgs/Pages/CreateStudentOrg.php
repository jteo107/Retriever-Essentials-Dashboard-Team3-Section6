<?php

namespace App\Filament\Resources\StudentOrgs\Pages;

use App\Filament\Resources\StudentOrgs\StudentOrgResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentOrg extends CreateRecord
{
    protected static string $resource = StudentOrgResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['remaining_budget'] =
            ($data['budget'] ?? 0) - ($data['spent'] ?? 0);
    
        return $data;
    }
}
