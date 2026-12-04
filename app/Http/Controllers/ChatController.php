<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Message;
use App\Models\Conversation;
use App\Notifications\GeneralNotification;

class ChatController extends Controller
{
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