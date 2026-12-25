<?php

return [
    /*
    |--------------------------------------------------------------------------
    | User Model
    |--------------------------------------------------------------------------
    |
    | The Eloquent model class representing users in the host application.
    |
    */
    'user_model' => \App\Models\User::class,

    /*
    |--------------------------------------------------------------------------
    | Database Connection
    |--------------------------------------------------------------------------
    |
    | Set this to a named connection from the host application's
    | config/database.php. When null, the application's default is used.
    |
    */
    'database_connection' => env('COMMUNICATION_DB_CONNECTION', 'salescrm'),

    /*
    |--------------------------------------------------------------------------
    | Load Package Migrations
    |--------------------------------------------------------------------------
    |
    | When enabled, the package will automatically register its migrations.
    | Disable this if you publish the migrations and manage them manually.
    |
    */
    'load_migrations' => true,

    /*
    |--------------------------------------------------------------------------
    | Table Names
    |--------------------------------------------------------------------------
    |
    | Customize the database table names used by the communication models
    | and migrations.
    |
    */
    'table_names' => [
        'threads' => 'communication_threads',
        'messages' => 'communication_messages',
        'notifications' => 'communication_notifications',
    ],

    /*
    |--------------------------------------------------------------------------
    | Allowed Enum Values
    |--------------------------------------------------------------------------
    |
    | Default enum values used by the package migrations.
    |
    */
    'entity_types' => ['stock', 'order'],
    'thread_statuses' => ['open', 'closed'],
    'message_types' => ['text', 'image', 'file'],
    'notification_types' => ['initial', 'reply'],
    'default_notification_type' => 'reply',
];
