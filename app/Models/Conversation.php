<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $table = 'conversations';

    protected $primaryKey = 'conversation_id';

    protected $fillable = [
        'project_id',
        'created_by',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(
            Project::class,
            'project_id',
            'project_id'
        );
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by',
            'user_id'
        );
    }

    public function participants(): HasMany
    {
        return $this->hasMany(
            ConversationParticipant::class,
            'conversation_id',
            'conversation_id'
        );
    }

    public function messages(): HasMany
    {
        return $this->hasMany(
            Message::class,
            'conversation_id',
            'conversation_id'
        );
    }


    public function latestMessage(): HasOne
    {
        return $this->hasOne(
            Message::class,
            'conversation_id',
            'conversation_id'
        )->latestOfMany('message_id');
    }
}
