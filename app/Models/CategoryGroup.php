<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'serial_number_format',
    ];

    /**
     * Relationship: A CategoryGroup has many Attendees.
     */
    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class, 'category_group_id', 'category_id');
    }

    /**
     * High performance metrics queries for the dashboard.
     */
    public function getMetricsAttribute(): array
    {
        $stats = $this->attendees()
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN is_exported = 1 THEN 1 ELSE 0 END) as exported')
            ->first();

        $total = (int) ($stats->total ?? 0);
        $exported = (int) ($stats->exported ?? 0);

        return [
            'total' => $total,
            'exported' => $exported,
            'remaining' => $total - $exported,
            'percentage' => $total > 0 ? round(($exported / $total) * 100) : 0,
        ];
    }
}
