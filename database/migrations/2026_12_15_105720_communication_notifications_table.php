<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
        $tableName = config('communication.table_names.notifications', 'communication_notifications');
        $notificationTypes = config('communication.notification_types', ['initial', 'reply']);
        $defaultNotificationType = config('communication.default_notification_type', 'initial');

        Schema::create($tableName, function (Blueprint $table) use ($notificationTypes, $defaultNotificationType) {
            $table->id();
            $table->string('user_id')->nullable();
            $table->integer('message_id')->nullable();
            $table->enum('notification_type', $notificationTypes)->default($notificationTypes[0] ?? 'initial');
            $table->tinyInteger('is_read')->default(0);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
