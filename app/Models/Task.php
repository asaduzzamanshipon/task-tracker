<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Mass-assignable attributes.
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'category',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'due_date' => 'date',
    ];

    // ----------------------------------------------------------------
    // Constants
    // ----------------------------------------------------------------

    const PRIORITIES  = ['low', 'medium', 'high'];
    const STATUSES    = ['pending', 'in_progress', 'completed'];
    const CATEGORIES  = ['personal', 'work', 'study', 'health', 'other'];

    // ----------------------------------------------------------------
    // Relationships
    // ----------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ----------------------------------------------------------------
    // Scopes
    // ----------------------------------------------------------------

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
              ->orWhere('description', 'like', "%{$term}%")
              ->orWhere('category', 'like', "%{$term}%");
        });
    }

    public function scopeByStatus($query, ?string $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeByPriority($query, ?string $priority)
    {
        return $priority ? $query->where('priority', $priority) : $query;
    }

    public function scopeByCategory($query, ?string $category)
    {
        return $category ? $query->where('category', $category) : $query;
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->isPast() && !$this->isCompleted();
    }

    public function priorityBadgeClass(): string
    {
        return match($this->priority) {
            'high'   => 'badge-high',
            'medium' => 'badge-medium',
            default  => 'badge-low',
        };
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'completed'   => 'badge-completed',
            'in_progress' => 'badge-progress',
            default       => 'badge-pending',
        };
    }
}
