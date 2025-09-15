<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSimulation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'simulation_id',
        'score',
        'answers_given',
    ];

    protected $casts = [
        'answers_given' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function simulation()
    {
        return $this->belongsTo(Simulation::class);
    }
}
