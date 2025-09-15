<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PointShopItem;

class PointShopItemsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'item_name' => 'Avatar Keren',
                'item_type' => 'avatar',
                'cost' => 500,
                'image_url' => '/shop/avatar1.png',
                'is_available' => true,
            ],
            [
                'item_name' => 'Tema Biru Galaxy',
                'item_type' => 'theme',
                'cost' => 1000,
                'image_url' => '/shop/theme_blue.png',
                'is_available' => true,
            ],
        ];

        foreach ($items as $item) {
            PointShopItem::firstOrCreate($item);
        }
    }
}
