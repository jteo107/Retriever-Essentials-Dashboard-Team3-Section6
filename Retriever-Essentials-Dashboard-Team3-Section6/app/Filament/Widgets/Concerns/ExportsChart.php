<?php

namespace App\Filament\Widgets\Concerns;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Adds an "Export" menu to a ChartWidget with two options:
 *  - Download PNG: saves the chart image (done in the browser, see the view).
 *  - Download CSV: saves the data behind the chart (exportCsv() below).
 *
 * Use it in any class that extends Filament\Widgets\ChartWidget.
 */
trait ExportsChart
{
    /**
     * Render our wrapper view (which includes Filament's chart view) instead of the default.
     * Done here rather than by overriding $view, since a trait can't redefine a parent's property.
     */
    public function render(): View
    {
        return view('filament.widgets.exportable-chart', $this->getViewData());
    }

    public function exportCsv(): StreamedResponse
    {
        $data = $this->getData();
        $labels = $data['labels'] ?? [];
        $datasets = $data['datasets'] ?? [];

        $header = ['Label'];
        foreach ($datasets as $i => $dataset) {
            $header[] = $dataset['label'] ?? 'Series '.($i + 1);
        }

        return response()->streamDownload(function () use ($header, $labels, $datasets) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_map($this->csvSafe(...), $header));

            foreach ($labels as $row => $label) {
                $line = [$label];
                foreach ($datasets as $dataset) {
                    $line[] = $dataset['data'][$row] ?? '';
                }
                fputcsv($out, array_map($this->csvSafe(...), $line));
            }

            fclose($out);
        }, $this->getExportFilename().'.csv', ['Content-Type' => 'text/csv']);
    }

    public function getExportFilename(): string
    {
        $name = Str::slug(strip_tags((string) $this->getHeading())) ?: Str::kebab(class_basename($this));

        return $name.'-'.now()->format('Y-m-d');
    }

    /**
     * Stop spreadsheet apps from treating a value like "=SUM(...)" as a formula.
     */
    private function csvSafe(mixed $value): mixed
    {
        if (is_string($value) && $value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
