<?php

namespace YesCommunication\Communication_v8\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use YesCommunication\Communication_v8\Models\CommunicationNotification;

class NotificationController extends Controller
{
    /**
     * Return unread and recent notifications for the authenticated user.
     */
    public function index(Request $request): JsonResponse
    {
        $userEmail = $request->user()?->email;

        if (! $userEmail) {
            return response()->json([
                'unread_count' => 0,
                'notifications' => [],
            ]);
        }

        $entityType = $request->query('entity_type');
        $entityId = $request->query('entity_id');

        $query = CommunicationNotification::forUser($userEmail);

        if ($entityType && $entityId) {
            $query->whereHas('message.thread', function ($q) use ($entityType, $entityId) {
                $q->where('entity_type', $entityType)
                    ->where('entity_id', $entityId);
            });
        }

        $unreadCount = (clone $query)->unread()->count();

        return response()->json([
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Mark a single notification as read.
     */
    public function markAsRead(Request $request, int|string $notification): JsonResponse
    {
        $userEmail = $request->user()?->email;

        $record = CommunicationNotification::forUser((string) $userEmail)->findOrFail($notification);
        $record->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json(['status' => 'ok']);
    }

    /**
     * Mark all notifications for the authenticated user as read.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $userEmail = $request->user()?->email;

        if ($userEmail) {
            $entityType = $request->input('entity_type');
            $entityId = $request->input('entity_id');

            $query = CommunicationNotification::forUser($userEmail)->unread();

            if ($entityType && $entityId) {
                $query->whereHas('message.thread', function ($q) use ($entityType, $entityId) {
                    $q->where('entity_type', $entityType)
                        ->where('entity_id', $entityId);
                });
            }

            $query->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}
