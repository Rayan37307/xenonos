<?php

namespace App\Http\Controllers\Api\Chat;

use App\Http\Controllers\Controller;
use App\Services\ChatService;
use App\Http\Resources\MessageResource;
use App\Events\UserTyping;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    public function __construct(
        private ChatService $chatService
    ) {}

    /**
     * Get conversations list.
     */
    public function conversations(Request $request): JsonResponse
    {
        $conversations = $this->chatService->getConversations($request->user());

        return response()->json([
            'conversations' => $conversations->map(function ($conv) {
                return [
                    'user' => [
                        'id' => $conv['user']->id,
                        'name' => $conv['user']->name,
                        'avatar' => $conv['user']->avatar ?? $conv['user']->getFirstMediaUrl('avatar'),
                    ],
                    'last_message' => new MessageResource($conv['last_message']),
                    'unread_count' => $conv['unread_count'],
                ];
            }),
        ]);
    }

    /**
     * Get private messages with a user.
     */
    public function getPrivateMessages(Request $request, int $userId): JsonResponse
    {
        $user = $request->user();
        $messages = $this->chatService->getPrivateMessages($user, $userId);

        return response()->json([
            'messages' => MessageResource::collection($messages),
        ]);
    }

    /**
     * Get project chat messages.
     */
    public function getProjectMessages(int $projectId): JsonResponse
    {
        $messages = $this->chatService->getProjectMessages($projectId);

        return response()->json([
            'messages' => MessageResource::collection($messages),
        ]);
    }

    /**
     * Send a private message.
     */
    public function sendPrivateMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $message = $this->chatService->sendPrivateMessage(
            $request->user(),
            $validated['receiver_id'],
            $validated['message']
        );

        return response()->json([
            'message' => 'Message sent successfully',
            'data' => new MessageResource($message),
        ], 201);
    }

    /**
     * Send a project chat message.
     */
    public function sendProjectMessage(Request $request, int $projectId): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $message = $this->chatService->sendProjectMessage(
            $request->user(),
            $projectId,
            $validated['message']
        );

        return response()->json([
            'message' => 'Message sent successfully',
            'data' => new MessageResource($message),
        ], 201);
    }

    /**
     * Mark message as read.
     */
    public function markAsRead(int $messageId): JsonResponse
    {
        $message = $this->chatService->markAsRead(
            \App\Models\Message::findOrFail($messageId)
        );

        return response()->json([
            'message' => 'Message marked as read',
        ]);
    }

    /**
     * Mark all messages as read.
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $user = $request->user();
        $senderId = $request->query('sender_id');
        $projectId = $request->query('project_id');

        $count = $this->chatService->markAllAsRead($user, $senderId, $projectId);

        return response()->json([
            'message' => 'All messages marked as read',
            'count' => $count,
        ]);
    }

    /**
     * Get unread message count.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = $this->chatService->getUnreadCount($request->user());

        return response()->json([
            'unread_count' => $count,
        ]);
    }
}
