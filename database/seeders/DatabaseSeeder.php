<?php

namespace Database\Seeders;

use App\Models\PointShopItem;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $defaultAvatar = PointShopItem::where('item_type', 'avatar')->first();
        $defaultTheme = PointShopItem::where('item_type', 'theme')->first();

        // User::create([
        //     'username' => 'Admin',
        //     'email' => 'admin@example.com',
        //     'password' => Hash::make('password'),
        //     'points' => 1000,
        //     'premium_access_until' => now()->addYears(1),
        //     'current_avatar_id' => $defaultAvatar ? $defaultAvatar->id : null,
        //     'current_theme_id' => $defaultTheme ? $defaultTheme->id : null,
        // ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'admin',
        //     'email' => 'admin@admin.com',
        // ]);


        //call BookSeeder
        $this->call(
            [
                BookSeeder::class,
                PostSeeder::class,
                ContactSeeder::class,
            SubjectsSeeder::class,
            QuestionsSeeder::class,
            PointShopItemsSeeder::class,
            BadgesSeeder::class,

            ]
        );
    }
}
