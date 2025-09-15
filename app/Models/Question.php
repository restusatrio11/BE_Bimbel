<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedSorts;
use Rupadana\ApiService\Contracts\HasAllowedFilters;

class Question extends Model implements HasAllowedFields, HasAllowedSorts, HasAllowedFilters
{
    use HasFactory;

    protected $fillable = [
        'text', 'correct_answer', 'explanation', 'subject_id','topic_id','answer_options'
    ];

     protected $casts = [
        'answer_options' => 'array',
    ];

    public function topic()
    {
        return $this->belongsTo(Topic::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
    public static function getAllowedFields(): array
    {
        return ['id', 'text', 'correct_answer', 'explanation', 'subject_id', 'created_at', 'updated_at'];
    }

    public static function getAllowedSorts(): array
    {
        return ['id', 'text', 'created_at'];
    }

    public static function getAllowedFilters(): array
    {
        return ['text', 'correct_answer', 'subject_id'];
    }
}
