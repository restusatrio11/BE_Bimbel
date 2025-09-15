<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Rupadana\ApiService\Contracts\HasAllowedFields;
use Rupadana\ApiService\Contracts\HasAllowedFilters;
use Rupadana\ApiService\Contracts\HasAllowedSorts;

class PointShopItem extends Model implements HasAllowedFields, HasAllowedSorts, HasAllowedFilters
{
    use HasFactory;

    protected $fillable = [
        'item_name', 'item_type', 'cost', 'image_url', 'is_available'
    ];

    public function purchases(): HasMany
    {
        return $this->hasMany(UserPurchase::class, 'item_id');
    }

    public static function getAllowedFields(): array
    {
        return ['id', 'item_name', 'item_type', 'cost', 'is_available', 'created_at', 'updated_at'];
    }

    public static function getAllowedSorts(): array
    {
        return ['id', 'item_name', 'cost', 'created_at'];
    }

    public static function getAllowedFilters(): array
    {
        return ['item_name', 'item_type', 'is_available'];
    }

}
