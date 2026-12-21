<?php

namespace YesCommunication\Communication\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunicationThread extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'entity_id',
        'entity_type',
        'title',
        'created_by',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'entity_id' => 'integer',
        'created_by' => 'string',
    ];

    /**
     * Get the table associated with the model.
     */
    public function getTable(): string
    {
        return config('communication.table_names.threads', 'communication_threads');
    }

    /**
     * Get the messages belonging to this thread.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(CommunicationMessage::class, 'thread_id');
    }

    /**
     * Get the user who created this thread.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            config('communication.user_model', \App\Models\User::class),
            'created_by',
            'email'
        );
    }

    /**
     * Scope a query to only include open threads.
     */
    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope a query to only include closed threads.
     */
    public function scopeClosed(Builder $query): Builder
    {
        return $query->where('status', 'closed');
    }

    /**
     * Scope a query to threads associated with a specific entity.
     */
    public function scopeForEntity(Builder $query, string $entityType, int $entityId): Builder
    {
        return $query->where('entity_type', $entityType)
            ->where('entity_id', $entityId);
    }
}
