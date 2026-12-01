<?php

namespace App\Filament\Imports;

use App\Models\Student;
use App\Models\StudentOrg;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class StudentImporter extends Importer
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('studentID')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('email')
                ->requiredMapping()
                ->rules(['required', 'email', 'max:255']),
            ImportColumn::make('ethnicity')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('race')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('age')
                ->numeric()
                ->rules(['nullable', 'integer', 'min:0', 'max:255']),
            ImportColumn::make('major')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('transfer_status')
                ->boolean()
                ->rules(['nullable', 'boolean']),
            ImportColumn::make('first_gen')
                ->requiredMapping()
                ->boolean()
                ->rules(['required', 'boolean']),
            ImportColumn::make('international')
                ->requiredMapping()
                ->boolean()
                ->rules(['required', 'boolean']),
            ImportColumn::make('student_class')
                ->requiredMapping()
                ->castStateUsing(fn (?string $state): ?string => filled($state) ? strtolower(trim($state)) : null)
                ->rules(['required', 'in:freshman,sophomore,junior,senior']),
            ImportColumn::make('organizations')
                ->fillRecordUsing(fn () => null) // not a real column; handled in afterSave()
                ->rules(['nullable']),
        ];
    }

    public function resolveRecord(): Student
    {
        return Student::firstOrNew(['studentID' => $this->data['studentID']]);
    }

    protected function afterSave(): void
    {
        $orgIds = collect(explode(',', $this->originalData['organizations'] ?? ''))
            ->map(fn ($id) => trim($id))
            ->filter()
            ->all();

        if ($orgIds === []) {
            return;
        }

        $this->record->studentOrgs()->syncWithoutDetaching(
            StudentOrg::whereIn('OrgID', $orgIds)->pluck('id')
        );
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your student import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}