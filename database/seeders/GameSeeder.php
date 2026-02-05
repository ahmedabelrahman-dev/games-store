<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $games = [
            [
                'title' => 'Neon Drift Legends',
                'description' => 'A high-speed cyber racing experience with neon-lit tracks and pulse-pounding synthwave vibes.',
                'price' => 24.99,
                'category' => 'Racing',
                'release_date' => '2025-10-12',
            ],
            [
                'title' => 'Shadowblade Protocol',
                'description' => 'Stealth-action combat meets tactical planning in a dystopian megacity.',
                'price' => 39.99,
                'category' => 'Action',
                'release_date' => '2024-06-21',
            ],
            [
                'title' => 'Cosmic Tactician',
                'description' => 'Build fleets, manage resources, and outsmart rivals in deep-space strategy warfare.',
                'price' => 29.99,
                'category' => 'Strategy',
                'release_date' => '2023-11-04',
            ],
            [
                'title' => 'Puzzle Forge: Echoes',
                'description' => 'Solve layered logic puzzles in a world where sound reshapes reality.',
                'price' => 14.99,
                'category' => 'Puzzle',
                'release_date' => '2024-03-15',
            ],
            [
                'title' => 'Mythic Realms Online',
                'description' => 'A sprawling RPG adventure with co-op raids and a living fantasy world.',
                'price' => 0.00,
                'category' => 'RPG',
                'release_date' => '2025-01-27',
            ],
            [
                'title' => 'Wanderer of the Wildlands',
                'description' => 'Explore ancient ruins, craft gear, and uncover secrets across vast open biomes.',
                'price' => 49.99,
                'category' => 'Adventure',
                'release_date' => '2024-09-09',
            ],
            [
                'title' => 'Zero Gravity Strikers',
                'description' => 'Fast-paced arena battles where momentum is everything.',
                'price' => 19.99,
                'category' => 'Action',
                'release_date' => '2023-07-02',
            ],
            [
                'title' => 'Circuit Breaker Rally',
                'description' => 'Precision driving and high-stakes tournaments across futuristic circuits.',
                'price' => 34.99,
                'category' => 'Racing',
                'release_date' => '2025-05-18',
            ],
            [
                'title' => 'Signal of the Ancients',
                'description' => 'Decode alien transmissions and unravel a galaxy-wide mystery.',
                'price' => 22.99,
                'category' => 'Puzzle',
                'release_date' => '2023-12-01',
            ],
            [
                'title' => 'Dynasty of Ashes',
                'description' => 'A strategic kingdom-builder with deep diplomacy and emergent conflicts.',
                'price' => 27.50,
                'category' => 'Strategy',
                'release_date' => '2024-08-30',
            ],
            [
                'title' => 'Crimson Covenant',
                'description' => 'A dark RPG featuring branching narratives and high-stakes combat.',
                'price' => 44.99,
                'category' => 'RPG',
                'release_date' => '2025-02-14',
            ],
            [
                'title' => 'Echoes of Valor',
                'description' => 'Lead a band of heroes across perilous lands in this cinematic adventure.',
                'price' => 41.00,
                'category' => 'Adventure',
                'release_date' => '2024-11-20',
            ],
        ];

        foreach ($games as $game) {
            $categoryId = $categories[$game['category']] ?? null;

            if (!$categoryId) {
                continue;
            }

            Game::updateOrCreate(
                ['slug' => Str::slug($game['title'])],
                [
                    'title' => $game['title'],
                    'description' => $game['description'],
                    'price' => $game['price'],
                    'category_id' => $categoryId,
                    'release_date' => $game['release_date'],
                    'cover_image' => null,
                ]
            );
        }
    }
}
