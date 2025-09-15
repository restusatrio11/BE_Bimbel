<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyChallenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_date',
        'end_date',
        'question_list',
        'points_reward',
    ];

    protected $casts = [
        'question_list' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function userStatuses()
    {
        return $this->hasMany(UserDailyChallengeStatus::class);
    }
}
