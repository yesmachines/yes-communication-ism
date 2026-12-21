# Yes Communication (`yes-communication/communication`)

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
            "url": "../laravel-yes-communication"
        }
    ],
    "require": {
        "yes-communication/communication": "@dev"
    }
}
```

Then run:

```bash
composer update yes-communication/communication
```

### From a Git / VCS repository

Add the repository to your host Laravel application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/your-org/yes-communication_v0.git"
        }
    ]
}
```

Then install:

```bash
composer require yes-communication/communication
```

## Configuration & Migrations

The service provider (`YesCommunication\Communication\CommunicationServiceProvider`) is registered automatically via Laravel package auto-discovery.

Publish the configuration file if you want to customize table names, the `User` model, or enum values:

```bash
php artisan vendor:publish --tag=communication-config
```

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
use YesCommunication\Communication\Models\CommunicationMessage;
use YesCommunication\Communication\Models\CommunicationParticipant;
use YesCommunication\Communication\Models\CommunicationThread;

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
