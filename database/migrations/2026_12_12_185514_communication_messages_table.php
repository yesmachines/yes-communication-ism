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
        $tableName = config('communication.table_names.messages', 'communication_messages');
        $messageTypes = config('communication.message_types', ['text', 'image', 'file']);
        $connection = config('communication.database_connection') ?: config('database.default');

        Schema::connection($connection)->create($tableName, function (Blueprint $table) use ($messageTypes) {
            $table->id();
            $table->integer('thread_id')->nullable();
            $table->string('sender_id')->nullable();
            $table->text('message')->nullable();
            $table->integer('parent_id')->nullable();
            $table->enum('message_type', $messageTypes)->default($messageTypes[0] ?? 'text');
            $table->timestamp('edited_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = config('communication.table_names.messages', 'communication_messages');
        $connection = config('communication.database_connection') ?: config('database.default');

        Schema::connection($connection)->dropIfExists($tableName);
    }
};
