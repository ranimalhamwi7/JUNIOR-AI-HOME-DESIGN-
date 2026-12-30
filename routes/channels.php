<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\ConversationParticipant;

/*
|--------------------------------------------------------------------------
| User Private Channel
|--------------------------------------------------------------------------
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->user_id === (string) $id;
});

/*
|--------------------------------------------------------------------------
| Conversation Private Channel
|--------------------------------------------------------------------------
*/

Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {
    return ConversationParticipant::where('conversation_id', $conversationId)
        ->where('user_id', $user->user_id)
        ->exists();
});
