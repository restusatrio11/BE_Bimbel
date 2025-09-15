<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Simulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'question_list',
        'duration',
        'correct_score',
        'incorrect_score',
        'unanswered_score',
    ];

    protected $casts = [
        'question_list' => 'array',
    ];

    public function userSimulations()
    {
        return $this->hasMany(UserSimulation::class);
    }
}
