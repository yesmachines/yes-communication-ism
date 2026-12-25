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
        $tableName = config('communication.table_names.threads', 'communication_threads');
        $entityTypes = config('communication.entity_types', ['stock', 'order']);
        $statuses = config('communication.thread_statuses', ['open', 'closed']);
        $connection = config('communication.database_connection') ?: config('database.default');

        Schema::connection($connection)->create($tableName, function (Blueprint $table) use ($entityTypes, $statuses) {
            $table->id();
            $table->integer('entity_id')->nullable();
            $table->enum('entity_type', $entityTypes)->nullable();
            $table->string('title')->nullable();
            $table->string('created_by')->nullable();
            $table->enum('status', $statuses)->default($statuses[0] ?? 'open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableName = config('communication.table_names.threads', 'communication_threads');
        $connection = config('communication.database_connection') ?: config('database.default');

        Schema::connection($connection)->dropIfExists($tableName);
    }
};
