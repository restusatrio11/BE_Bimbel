<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Rupadana\ApiService\Contracts\HasAllowedSorts;
use Spatie\QueryBuilder\AllowedFields;
use Spatie\QueryBuilder\AllowedSorts;
use Spatie\QueryBuilder\AllowedFilters;

class ForumThread extends Model implements HasAllowedFields, HasAllowedSorts, HasAllowedFilters
{
    use HasFactory;

    protected $fillable = [
        'title', 'user_id', 'content'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumReply::class, 'thread_id');
    }

        public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

   public function tags()
{
    return $this->belongsToMany(Tag::class, 'forum_thread_tag', 'thread_id', 'tag_id');
}

   public static function getAllowedFields(): array
    {
        return ['id', 'title', 'content', 'user_id', 'category_id', 'is_pinned', 'is_locked', 'created_at'];
    }

    public static function getAllowedSorts(): array
    {
        return ['id', 'title', 'created_at'];
    }

    public static function getAllowedFilters(): array
    {
        return ['title', 'user_id', 'category_id', 'is_pinned', 'is_locked'];
    }

}
