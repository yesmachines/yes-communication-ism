<?php

namespace YesCommunication\Communication_v8\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Routing\Controller;
use YesCommunication\Communication_v8\Models\CommunicationMessage;
use YesCommunication\Communication_v8\Models\CommunicationNotification;
use YesCommunication\Communication_v8\Models\CommunicationThread;

class ThreadMessageController extends Controller
{
    /**
     * Create (or retrieve) a communication thread for an entity.
     */
    public function storeThread(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'entity_type' => ['required', 'string', 'max:50'],
            'entity_id' => ['required', 'integer'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $thread = CommunicationThread::firstOrCreate(
            [
                'entity_type' => $validated['entity_type'],
                'entity_id' => $validated['entity_id'],
            ],
            [
                'title' => $validated['title'] ?? null,
                'created_by' => $request->user()?->email,
                'status' => 'open',
            ]
        );

        return response()->json([
            'thread' => [
                'id' => $thread->id,
                'title' => $thread->title,
                'status' => $thread->status,
            ],
        ], 201);
    }

    /**
     * Return all top-level messages and nested replies for a thread.
     */
    public function index(CommunicationThread $thread): JsonResponse
    {
            
        $messages = $thread->messages()
            ->whereNull('parent_id')
            ->with(['sender', 'replies.sender'])
            ->orderBy('created_at')
            ->get()
            ->map(fn (CommunicationMessage $message) => $this->formatMessage($message));

           
        return response()->json([
            'thread' => [
                'id' => $thread->id,
                'title' => $thread->title,
                'status' => $thread->status,
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Store a new text message or reply in the thread.
     */
    public function store(Request $request, CommunicationThread $thread): JsonResponse
    {
        $messagesTable = config('communication.table_names.messages', 'communication_messages');
        $connection = config('communication.database_connection');
        if ($connection) {
            $messagesTable = $connection.'.'.$messagesTable;
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
            'parent_id' => ['nullable', 'integer', "exists:{$messagesTable},id"],
        ]);

        $senderId = $request->user()?->email ?? ($request->input('sender_id') ?: null);

        $count = $thread->messages()->count();

        $message = $thread->messages()->create([
            'sender_id' => $senderId,
            'message' => $validated['message'],
            'parent_id' => $validated['parent_id'] ?? null,
            'message_type' => 'text',
        ]);

        if (!empty($validated['parent_id']) && $thread->created_by && $thread->created_by !== $senderId) {

            if($count > 0){
                $thread->messages()->get()->each(function (CommunicationMessage $msg) use ($senderId, $message) {
                    if ($msg->sender_id && $msg->sender_id !== $senderId && $msg->id !== $message->id) {
                        CommunicationNotification::create([
                            'user_id' => $msg->sender_id,
                            'message_id' => $message->id,
                            'notification_type' => config('communication.default_notification_type', 'reply'),
                            'is_read' => false,
                        ]);
                    }
                });  
            }else{
                // if($thread->entity_id && $thread->entity_type == 'order'){

                //     CommunicationNotification::create([
                //             'user_id' => $order_details->user_email,
                //             'message_id' => $message->id,
                //             'notification_type' => config('communication.default_notification_type', 'reply'),
                //             'is_read' => false,
                //         ]);
                    
                // }
            }
        }
        $message->load(['sender', 'replies.sender']);

        return response()->json([
            'message' => $this->formatMessage($message),
        ], 201);
    }

    /**
     * Format a message and its replies for the Blade UI.
     *
     * @return array<string, mixed>
     */
    protected function formatMessage(CommunicationMessage $message): array
    {
        $senderName = $message->sender?->name ?? ($message->sender_id ?: 'User');

        return [
            'id' => $message->id,
            'parent_id' => $message->parent_id,
            'sender_id' => $message->sender_id,
            'sender_name' => $senderName,
            'sender_initials' => $this->initials($senderName),
            'message' => $message->message,
            'created_at_formatted' => $message->created_at?->format('g:i A') ?? '',
            'replies' => $message->relationLoaded('replies')
                ? $message->replies->map(fn (CommunicationMessage $reply) => $this->formatMessage($reply))->values()->all()
                : [],
        ];
    }

    /**
     * Extract up to two uppercase initials from a user's name.
     */
    protected function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $letters = array_map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)), array_slice($parts, 0, 2));

        return implode('', $letters) ?: 'U';
    }
}
