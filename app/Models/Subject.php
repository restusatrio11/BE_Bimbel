<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedSorts;
use Rupadana\ApiService\Contracts\HasAllowedFilters;

class Subject extends Model implements HasAllowedFields, HasAllowedSorts, HasAllowedFilters
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

     public static function getAllowedFields(): array
    {
        return ['id', 'name', 'created_at', 'updated_at'];
    }

    public static function getAllowedSorts(): array
    {
        return ['id', 'name', 'created_at'];
    }

    public static function getAllowedFilters(): array
    {
        return ['name'];
    }
}
