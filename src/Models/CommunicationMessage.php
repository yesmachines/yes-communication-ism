<?php

namespace YesCommunication\Communication\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommunicationMessage extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'thread_id',
        'sender_id',
        'message',
        'parent_id',
        'message_type',
        'edited_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'thread_id' => 'integer',
        'sender_id' => 'string',
        'parent_id' => 'integer',
        'edited_at' => 'datetime',
    ];

    /**
     * Get the table associated with the model.
     */
    public function getTable(): string
    {
        return config('communication.table_names.messages', 'communication_messages');
    }

    /**
     * Get the thread that this message belongs to.
     */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(CommunicationThread::class, 'thread_id');
    }

    /**
     * Get the user who sent this message.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(
            config('communication.user_model', \App\Models\User::class),
            'sender_id',
            'email'
        );
    }

    /**
     * Get the parent message if this is a reply.
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /**
     * Get the replies to this message.
     */
    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * Get the notifications generated for this message.
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(CommunicationNotification::class, 'message_id');
    }
}
