<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendee extends Model
{
    use HasFactory;

    protected $fillable = [
        'unique_code',
        'first_name',
        'last_name',
        'email',
        'category_group_id',
        'category_name',
        'category_id',
        'status',
        'custom_meta',
    ];

    protected $casts = [
        'is_exported' => 'boolean',
        'status' => 'integer',
        'custom_meta' => 'array',
    ];

    /**
     * Get the full name of the attendee.
     */
    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    /**
     * Relationship: An attendee belongs to a Category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: An attendee belongs to a CategoryGroup.
     */
    public function categoryGroup(): BelongsTo
    {
        return $this->belongsTo(CategoryGroup::class, 'category_group_id', 'category_id');
    }

    /**
     * Scope: Only return attendees that are successfully synced to Dreamcast API.
     */
    public function scopeSynced($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Scope: Only return attendees that are drafts (unsynced).
     */
    public function scopeDrafts($query)
    {
        return $query->where('status', 0);
    }

    /**
     * Scope: Only return attendees that have been exported in a ZIP archive.
     */
    public function scopeExported($query)
    {
        return $query->where('is_exported', true);
    }

    /**
     * Scope: Only return attendees that are pending ZIP export.
     */
    public function scopePendingExport($query)
    {
        return $query->where('is_exported', false);
    }
}
