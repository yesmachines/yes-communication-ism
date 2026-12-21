<?php

namespace YesCommunication\Communication\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunicationNotification extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'message_id',
        'notification_type',
        'is_read',
        'read_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'user_id' => 'string',
        'message_id' => 'integer',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the table associated with the model.
     */
    public function getTable(): string
    {
        return config('communication.table_names.notifications', 'communication_notifications');
    }

    /**
     * Get the user that receives this notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(
            config('communication.user_model', \App\Models\User::class),
            'user_id',
            'email'
        );
    }

    /**
     * Get the message associated with this notification.
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(CommunicationMessage::class, 'message_id');
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to notifications for a specific user.
     */
    public function scopeForUser(Builder $query, string $userEmail): Builder
    {
        return $query->where('user_id', $userEmail);
    }
}
