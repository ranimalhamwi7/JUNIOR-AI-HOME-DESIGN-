<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use App\Notifications\GeneralNotification;
use App\Models\ConversationParticipant;
use App\Events\MessageSent;

class ChatController extends Controller
{
    // Create a new conversation
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,user_id',
            'project_id' => 'nullable|exists:projects,project_id',
        ]);

        $user = $request->user();
        $receiver = User::findOrFail($validated['receiver_id']);

        // Prevent starting a conversation with yourself
        if ($user->user_id == $receiver->user_id) {
            return response()->json([
                'message' => 'You cannot start a conversation with yourself.'
            ], 422);
        }

        // Check who is allowed to start conversations
        $allowed = match ($user->role) {
            'client' => in_array($receiver->role, ['engineer', 'company']),
            'engineer' => $receiver->role === 'company',
            default => false,
        };

        if (!$allowed) {
            return response()->json([
                'message' => 'You are not allowed to start a conversation with this user.'
            ], 403);
        }

        // Check if conversation already exists between these two users
        $existingConversation = Conversation::whereHas('participants', function ($query) use ($user) {
            $query->where('user_id', $user->user_id);
        })
            ->whereHas('participants', function ($query) use ($receiver) {
                $query->where('user_id', $receiver->user_id);
            })
            ->first();

        if ($existingConversation) {
            return response()->json([
                'message' => 'Conversation already exists.',
                'data' => $existingConversation
            ]);
        }

        // Create conversation
        $conversation = Conversation::create([
            'project_id' => $validated['project_id'] ?? null,
            'created_by' => $user->user_id,
        ]);

        // Add both users as participants
        ConversationParticipant::create([
            'conversation_id' => $conversation->conversation_id,
            'user_id' => $user->user_id,
            'joined_at' => now(),
        ]);

        ConversationParticipant::create([
            'conversation_id' => $conversation->conversation_id,
            'user_id' => $receiver->user_id,
            'joined_at' => now(),
        ]);

        return response()->json([
            'message' => 'Conversation created successfully.',
            'data' => $conversation->load('participants.user'),
        ], 201);
    }
    // 4. Send a message
    public function sendMessage(Request $request, $conversationId)
    {
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $userId = $request->user()->user_id;

        $conversation = Conversation::where(
            'conversation_id',
            $conversationId
        )
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with('participants')
            ->first();

        if (!$conversation) {
            return response()->json([
                'message' => 'Conversation not found or access denied'
            ], 404);
        }

        $receiver = $conversation->participants
            ->first(function ($participant) use ($userId) {
                return $participant->user_id != $userId;
            });

        if (!$receiver) {
            return response()->json([
                'message' => 'No receiver found'
            ], 422);
        }

        // Create message
        $message = Message::create([
            'conversation_id' => $conversationId,
            'content' => $validated['content'],
            'sent_date' => now()->toDateString(),
            'status' => 'sent',
            'sender_id' => $userId,
            'receiver_id' => $receiver->user_id,
        ]);

        $conversation->touch();
        MessageSent::dispatch($message);


        // Send notification to receiver
        $receiverUser = User::find($receiver->user_id);

        if ($receiverUser) {
            $senderName = $request->user()->name;

            $receiverUser->notify(
                new GeneralNotification(
                    'New Message',
                    'You have received a new message from ' . $senderName,
                    'new_message',
                    [
                        'conversation_id' => $conversationId,
                        'message_id' => $message->message_id,
                        'sender_id' => $userId,
                    ]
                )
            );
        }

        return response()->json([
            'message' => 'Message sent successfully',
            'data' => $message->load(['sender', 'receiver'])
        ], 201);
    }
    // Get all conversations of the authenticated user
    public function index(Request $request)
    {
        $userId = $request->user()->user_id;

        $conversations = Conversation::whereHas('participants', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })
            ->with([
                'participants.user',
                'latestMessage',
            ])
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'data' => $conversations
        ]);
    }
    // Show one conversation with its messages
    public function show(Request $request, $conversationId)
    {
        $userId = $request->user()->user_id;

        $conversation = Conversation::where('conversation_id', $conversationId)
            ->whereHas('participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->with([
                'participants.user',
                'messages.sender',
                'messages.receiver',
            ])
            ->first();

        if (!$conversation) {
            return response()->json([
                'message' => 'Conversation not found or access denied.'
            ], 404);
        }

        return response()->json([
            'data' => $conversation
        ]);
    }

    // 5. Mark a message as read
    public function markAsRead(Request $request, $messageId)
    {
        $userId = $request->user()->user_id;

        $message = Message::where('message_id', $messageId)
            ->where('receiver_id', $userId)
            ->whereHas('conversation.participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->first();

        if (!$message) {
            return response()->json([
                'message' => 'Message not found'
            ], 404);
        }

        $message->update([
            'status' => 'read'
        ]);

        return response()->json([
            'message' => 'Message marked as read successfully',
            'data' => $message
        ]);
    }

    // 6. Get unread messages count
    public function unreadCount(Request $request)
    {
        $userId = $request->user()->user_id;

        $count = Message::where('receiver_id', $userId)
            ->where('status', 'sent')
            ->whereHas('conversation.participants', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->count();

        return response()->json([
            'unread_messages_count' => $count
        ]);
    }
}
