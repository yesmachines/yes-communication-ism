# Yes Communication v8 (`yescommunication/communication_v8`)

A reusable Laravel package providing communication threads, messages, and participants for multiple Laravel applications via Composer.

## Requirements

- PHP 8.0.2 or newer
- Laravel 9 or newer

## Installation

### From a local path repository (monorepo / local development)

In your host Laravel application's `composer.json`, add a `path` repository and require the package:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../yes-communication-ism"
        }
    ],
    "require": {
        "yescommunication/communication_v8": "@dev"
    }
}
```

Then run:

```bash
composer update yescommunication/communication_v8
```

### From a Git / VCS repository

Add the repository to your host Laravel application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/yesmachines/yes-communication-ism.git"
        }
    ]
}
```

Then install:

```bash
composer require yescommunication/communication_v8
```

## Configuration & Migrations

The service provider (`YesCommunication\Communication_v8\CommunicationServiceProvider`) is registered automatically via Laravel package auto-discovery.

Publish the configuration file if you want to customize table names, the `User` model, or enum values:

```bash
php artisan vendor:publish --tag=communication-config
```

To store communication tables on a named host database connection, set
`COMMUNICATION_DB_CONNECTION` to that connection name. For example, if the host
defines a `salescrm` connection in `config/database.php`, add this to its `.env`:

```dotenv
COMMUNICATION_DB_CONNECTION=salescrm
```

The package models and migrations will use that connection. If the communication
tables already exist there and are managed separately, disable package migrations
in the published configuration with `'load_migrations' => false`.

Package migrations are loaded automatically by default (`load_migrations => true`). Run:

```bash
php artisan migrate
```

If you prefer to customize the migration files in your host app, set `'load_migrations' => false` in `config/communication.php` and publish them:

```bash
php artisan vendor:publish --tag=communication-migrations
```

## Usage

```php
use YesCommunication\Communication_v8\Models\CommunicationMessage;
use YesCommunication\Communication_v8\Models\CommunicationParticipant;
use YesCommunication\Communication_v8\Models\CommunicationThread;

$thread = CommunicationThread::create([
    'entity_id' => 101,
    'entity_type' => 'order',
    'title' => 'Order #101',
    'created_by' => auth()->id(),
    'status' => 'open',
]);

$message = $thread->messages()->create([
    'sender_id' => auth()->id(),
    'message' => 'Hello!',
    'message_type' => 'text',
]);

$participant = $thread->participants()->create([
    'user_id' => auth()->id(),
    'last_read_at' => now(),
]);
```
