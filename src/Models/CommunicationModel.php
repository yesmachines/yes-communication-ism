<?php

namespace YesCommunication\Communication_v8\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

abstract class CommunicationModel extends Model
{
    public function getConnectionName()
    {
        return $this->connection
            ?: config('communication.database_connection')
            ?: parent::getConnectionName();
    }

    protected function belongsToCommunicationUser(string $foreignKey): BelongsTo
    {
        $relation = $this->belongsTo(
            config('communication.user_model', \App\Models\User::class),
            $foreignKey,
            'email'
        );

        if (method_exists($relation->getRelated(), 'trashed')) {
            $relation->withTrashed();
        }

        return $relation;
    }
}
