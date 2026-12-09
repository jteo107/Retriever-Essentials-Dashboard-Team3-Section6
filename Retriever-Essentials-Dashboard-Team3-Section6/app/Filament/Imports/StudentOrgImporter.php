<?php

namespace App\Filament\Imports;

use App\Models\StudentOrg;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class StudentOrgImporter extends Importer
{
    protected static ?string $model = StudentOrg::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('OrgID')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('email')
                ->requiredMapping()
                ->rules(['required', 'email', 'max:255']),
            ImportColumn::make('attendance')
                ->numeric()
                ->rules(['nullable', 'integer', 'min:0']),
            ImportColumn::make('department')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('budget')
                ->numeric()
                ->rules(['nullable', 'numeric', 'min:0']),
            ImportColumn::make('remaining_budget')
                ->numeric()
                ->rules(['nullable', 'numeric']),
            ImportColumn::make('spent')
                ->numeric()
                ->rules(['nullable', 'numeric', 'min:0']),
        ];
    }

    public function resolveRecord(): StudentOrg
    {
        return StudentOrg::firstOrNew(['OrgID' => $this->data['OrgID']]);
    }

    protected function beforeSave(): void
    {
        $this->record->remaining_budget =
            (float) $this->record->budget - (float) $this->record->spent;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your student org import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
