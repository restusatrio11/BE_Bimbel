<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumLike extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'thread_id', 'reply_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function thread(): BelongsTo
    {
        return $this->belongsTo(ForumThread::class);
    }

    public function reply(): BelongsTo
    {
        return $this->belongsTo(ForumReply::class);
    }
}
