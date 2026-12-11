<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AI\GeminiChatService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\AIConversation;
use Exception;

class AIChatController extends Controller
{
    protected $geminiChatService;

    public function __construct(GeminiChatService $geminiChatService)
    {
        $this->geminiChatService = $geminiChatService;
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'conversation_id' => 'nullable|integer',
        ]);

        try {
            $user = $request->user();

            // Get existing conversation or prepare a new one
            $conversation = null;
            $history = [];

            if (!empty($validated['conversation_id'])) {

                // Only allow the owner to access this conversation
                $conversation = $user->aiConversations()
                    ->where('conversation_id', $validated['conversation_id'])
                    ->first();

                if (!$conversation) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Conversation not found.'
                    ], 404);
                }

                // Load the last 20 messages from database
                $previousMessages = $conversation->messages()
                    ->orderByDesc('created_at')
                    ->orderByDesc('message_id')
                    ->take(20)
                    ->get()
                    ->reverse();

                foreach ($previousMessages as $previousMessage) {
                    $history[] = [
                        'role' => $previousMessage->role,
                        'text' => $previousMessage->content
                    ];
                }
            }

            // Get AI response
            $answer = $this->geminiChatService->sendMessage(
                $validated['message'],
                $history
            );

            // Create conversation only after successful AI response
            if (!$conversation) {
                $conversation = AIConversation::create([
                    'user_id' => $user->user_id,
                    'title' => Str::limit($validated['message'], 60, '...')
                ]);
            }

            // Save both messages
            DB::transaction(function () use ($conversation, $validated, $answer) {

                $conversation->messages()->create([
                    'role' => 'user',
                    'content' => $validated['message']
                ]);

                $conversation->messages()->create([
                    'role' => 'model',
                    'content' => $answer
                ]);
            });

            return response()->json([
                'success' => true,
                'message' => 'AI response generated successfully.',
                'conversation_id' => $conversation->conversation_id,
                'answer' => $answer
            ], 200);
        } catch (Exception $e) {

            Log::error('AI Chat Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'ARCHORA AI Consultant is temporarily busy. Please try again in a few moments.'
            ], 500);
        }
    }
    // Get all conversations of the logged-in user
    public function index(Request $request)
    {
        $conversations = $request->user()
            ->aiConversations()
            ->withCount('messages')
            ->orderByDesc('updated_at')
            ->get();

        return response()->json([
            'success' => true,
            'conversations' => $conversations
        ], 200);
    }


    // Get one conversation with all its messages
    public function show(Request $request, $id)
    {
        $conversation = $request->user()
            ->aiConversations()
            ->with(['messages' => function ($query) {
                $query->orderBy('created_at')
                    ->orderBy('message_id');
            }])
            ->where('conversation_id', $id)
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation not found.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'conversation' => $conversation
        ], 200);
    }


    // Delete a conversation
    public function destroy(Request $request, $id)
    {
        $conversation = $request->user()
            ->aiConversations()
            ->where('conversation_id', $id)
            ->first();

        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Conversation not found.'
            ], 404);
        }

        $conversation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Conversation deleted successfully.'
        ], 200);
    }
}
