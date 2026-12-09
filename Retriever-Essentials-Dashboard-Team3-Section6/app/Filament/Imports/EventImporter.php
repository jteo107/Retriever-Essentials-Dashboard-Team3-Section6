<?php

namespace App\Filament\Imports;

use App\Models\Event;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class EventImporter extends Importer
{
    protected static ?string $model = Event::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('event_id')
                ->requiredMapping()
                ->rules(['required', 'max:255']),
            ImportColumn::make('description')
                ->rules(['nullable']),
            ImportColumn::make('event_date')
                ->requiredMapping()
                ->rules(['required', 'date']),
            ImportColumn::make('location')
                ->rules(['nullable', 'max:255']),
            ImportColumn::make('attendance')
                ->numeric()
                ->rules(['nullable', 'integer', 'min:0']),
            ImportColumn::make('cost')
                ->numeric()
                ->rules(['nullable', 'numeric', 'min:0'])
                ->fillRecordUsing(fn (\App\Models\Event $record, ?string $state) =>
                    $record->cost = filled($state) ? (float) $state : ($record->cost ?? 0)),
            ImportColumn::make('studentOrg')
                ->relationship(resolveUsing: 'OrgID'),
        ];
    }

    public function resolveRecord(): Event
    {
        return Event::firstOrNew([
            'event_id' => $this->data['event_id'],
        ]);
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your event import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}
