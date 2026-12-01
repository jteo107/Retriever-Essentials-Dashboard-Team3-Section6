<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A service: how many students it served and what it cost to run.
 */
class Service extends Model
{
    public const CATEGORIES = [
        'food' => 'Food',
        'hygiene' => 'Hygiene',
        'clothing' => 'Clothing',
        'school_supplies' => 'School Supplies',
        'financial' => 'Financial Assistance',
        'other' => 'Other',
    ];

    protected $fillable = [
        'service_id',
        'name',
        'category',
        'students_served',
        'operating_cost',
        'notes',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'students_served' => 'integer',
        'operating_cost' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Each entry is one period of a service (its start_date to end_date); entries with the same name
     * are the same service. This is the service's full range: the earliest start and latest end
     * across all of its entries, and how many entries (periods) it has.
     *
     * @return array{start: ?\Illuminate\Support\Carbon, end: ?\Illuminate\Support\Carbon, periods: int}
     */
    public static function rangeFor(string $name): array
    {
        static::$ranges ??= static::query()
            ->selectRaw('name, MIN(start_date) as range_start, MAX(end_date) as range_end, COUNT(*) as periods')
            ->groupBy('name')
            ->get()
            ->keyBy('name');

        $row = static::$ranges->get($name);

        return [
            'start' => $row?->range_start ? \Illuminate\Support\Carbon::parse($row->range_start) : null,
            'end' => $row?->range_end ? \Illuminate\Support\Carbon::parse($row->range_end) : null,
            'periods' => (int) ($row?->periods ?? 0),
        ];
    }

    /**
     * The service's full range as text, e.g. "Aug 24, 2026 – May 20, 2027 (2 periods)", or null
     * when none of its entries have dates.
     */
    public static function rangeLabel(string $name): ?string
    {
        ['start' => $start, 'end' => $end, 'periods' => $periods] = static::rangeFor($name);

        if (! $start && ! $end) {
            return null;
        }

        $label = ($start?->format('M j, Y') ?? '?').' – '.($end?->format('M j, Y') ?? '?');

        return $periods > 1 ? "{$label} ({$periods} periods)" : $label;
    }

    /** Per-request cache for rangeFor(); cleared whenever a service is saved or deleted. */
    protected static ?\Illuminate\Support\Collection $ranges = null;

    protected static function booted(): void
    {
        static::saved(fn () => static::$ranges = null);
        static::deleted(fn () => static::$ranges = null);
    }

    /**
     * Operating cost divided by students served, or null when no students were served.
     */
    public function getCostPerStudentAttribute(): ?float
    {
        return $this->students_served > 0
            ? round((float) $this->operating_cost / $this->students_served, 2)
            : null;
    }
}
