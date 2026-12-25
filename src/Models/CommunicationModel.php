<?php

namespace YesCommunication\Communication_v8\Models;

use Illuminate\Database\Eloquent\Model;

abstract class CommunicationModel extends Model
{
    public function getConnectionName()
    {
        return $this->connection
            ?: config('communication.database_connection')
            ?: parent::getConnectionName();
    }
}
