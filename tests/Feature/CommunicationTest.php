<?php

namespace YesCommunication\Communication_v8\Tests\Feature;

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use YesCommunication\Communication_v8\Models\CommunicationMessage;
use YesCommunication\Communication_v8\Models\CommunicationNotification;
use YesCommunication\Communication_v8\Models\CommunicationThread;
use YesCommunication\Communication_v8\Tests\TestCase;

class CommunicationTest extends TestCase
{
    public function test_package_migrations_create_expected_tables(): void
    {
        $this->assertTrue(Schema::hasTable('communication_threads'));
        $this->assertTrue(Schema::hasTable('communication_messages'));
        $this->assertTrue(Schema::hasTable('communication_notifications'));
    }

    public function test_models_use_the_configured_database_connection(): void
    {
        config(['communication.database_connection' => 'testing']);

        $this->assertSame('testing', (new CommunicationMessage())->getConnection()->getName());
        $this->assertSame('testing', (new CommunicationNotification())->getConnection()->getName());
        $this->assertSame('testing', (new CommunicationThread())->getConnection()->getName());
    }

    public function test_sender_relationship_does_not_require_a_soft_delete_column(): void
    {
        config(['communication.user_model' => CommunicationSoftDeletingUser::class]);

        $sql = (new CommunicationMessage())->sender()->getQuery()->toSql();

        $this->assertStringNotContainsString('deleted_at', $sql);
    }

    public function test_thread_messages_and_notifications_relationships(): void
    {
        $thread = CommunicationThread::create([
            'entity_id' => 42,
            'entity_type' => 'order',
            'title' => 'Order #42 inquiry',
            'created_by' => 'alice@example.com',
            'status' => 'open',
        ]);

        $parentMessage = CommunicationMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => 'alice@example.com',
            'message' => 'Initial question',
            'message_type' => 'text',
        ]);

        $replyMessage = CommunicationMessage::create([
            'thread_id' => $thread->id,
            'sender_id' => 'bob@example.com',
            'message' => 'Follow-up reply',
            'parent_id' => $parentMessage->id,
            'message_type' => 'text',
        ]);

        $notification = CommunicationNotification::create([
            'user_id' => 'alice@example.com',
            'message_id' => $replyMessage->id,
            'notification_type' => 'reply',
            'is_read' => false,
        ]);

        $this->assertCount(2, $thread->messages);
        $this->assertTrue($parentMessage->replies->contains($replyMessage));
        $this->assertEquals($parentMessage->id, $replyMessage->parent->id);
        $this->assertEquals($replyMessage->id, $notification->message->id);
        $this->assertCount(1, CommunicationNotification::unread()->forUser('alice@example.com')->get());
        $this->assertCount(1, CommunicationThread::open()->forEntity('order', 42)->get());
    }
}

class CommunicationSoftDeletingUser extends Model
{
    use SoftDeletes;
}
