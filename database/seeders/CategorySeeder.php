<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        // Main categories from FreeToGame API
        Category::insert([
            // Primary genres
            ['name' => 'MMORPG', 'icon' => '🗡️', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Shooter', 'icon' => '🔫', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Strategy', 'icon' => '🧠', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'MOBA', 'icon' => '⚔️', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Racing', 'icon' => '🏎️', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sports', 'icon' => '⚽', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Social', 'icon' => '👥', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sandbox', 'icon' => '🏗️', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Battle Royale', 'icon' => '🎯', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Card Game', 'icon' => '🃏', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fighting', 'icon' => '🥊', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Action RPG', 'icon' => '⚡', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Action', 'icon' => '💥', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'MMO', 'icon' => '🌐', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'MMOFPS', 'icon' => '🎮', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Fantasy', 'icon' => '🧙', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sci-Fi', 'icon' => '🚀', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Survival', 'icon' => '🏕️', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Horror', 'icon' => '👻', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Puzzle', 'icon' => '🧩', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
