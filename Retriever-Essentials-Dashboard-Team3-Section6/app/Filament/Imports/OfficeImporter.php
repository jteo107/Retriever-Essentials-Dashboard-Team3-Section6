<?php

namespace App\Filament\Imports;

use App\Models\Office;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class OfficeImporter extends Importer
{
    protected static ?string $model = Office::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('office_id')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('email')
                ->requiredMapping()
                ->rules(['required', 'email', 'max:255']),
            ImportColumn::make('office_head')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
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

    public function resolveRecord(): ?Office
    {
        return Office::firstOrNew([
            'office_id' => $this->data['office_id'],
        ]);
    }

    protected function beforeSave(): void
    {
        $this->record->remaining_budget =
            (float) $this->record->budget - (float) $this->record->spent;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your office import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
