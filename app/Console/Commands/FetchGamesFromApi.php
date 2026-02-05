<?php

namespace App\Console\Commands;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FetchGamesFromApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'games:fetch {--limit=500 : Maximum number of games to fetch}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch games from CheapShark API and store in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Fetching games from CheapShark API...');

        try {
            $limit = (int) $this->option('limit');
            $allGames = [];
            $pageSize = 60; // CheapShark returns max 60 per page
            $pageNumber = 0;

            // Fetch games page by page
            while (count($allGames) < $limit) {
                $response = Http::get('https://www.cheapshark.com/api/1.0/deals', [
                    'pageNumber' => $pageNumber,
                    'pageSize' => $pageSize,
                    'sortBy' => 'Recent',
                ]);

                if (!$response->successful()) {
                    break;
                }

                $deals = $response->json();
                if (empty($deals)) {
                    break;
                }

                $allGames = array_merge($allGames, $deals);
                $pageNumber++;
                
                if (count($deals) < $pageSize) {
                    break;
                }
            }

            $games = array_slice($allGames, 0, $limit);
            $this->info('Found ' . count($games) . ' games. Importing...');

            $bar = $this->output->createProgressBar(count($games));
            $bar->start();

            $imported = 0;
            $updated = 0;
            $errors = 0;

            foreach ($games as $gameData) {
                try {
                    // Determine genre/category from store or title
                    $genre = $this->determineGenre($gameData['title']);
                    $category = null;
                    if ($genre) {
                        $category = Category::firstOrCreate(
                            ['name' => $genre],
                            ['icon' => $this->getCategoryIcon($genre)]
                        );
                    }

                    // Determine platform
                    $platform = $this->determinePlatform($gameData['title']);

                    // Create or update game
                    $game = Game::updateOrCreate(
                        ['api_id' => $gameData['dealID']],
                        [
                            'title' => $gameData['title'],
                            'slug' => Str::slug($gameData['title']) . '-' . substr($gameData['dealID'], 0, 8),
                            'description' => 'Available for $' . $gameData['salePrice'] . ' (Was $' . $gameData['normalPrice'] . '). Save ' . round($gameData['savings']) . '%!',
                            'short_description' => 'Save ' . round($gameData['savings']) . '% on this deal!',
                            'price' => (float) $gameData['salePrice'],
                            'thumbnail' => $gameData['thumb'],
                            'cover_image' => $gameData['thumb'],
                            'game_url' => 'https://www.cheapshark.com/redirect?dealID=' . $gameData['dealID'],
                            'genre' => $genre,
                            'platform' => $platform,
                            'publisher' => $this->getStoreName($gameData['storeID']),
                            'developer' => 'Various',
                            'category_id' => $category?->id,
                            'release_date' => isset($gameData['releaseDate']) && $gameData['releaseDate'] > 0
                                ? date('Y-m-d', $gameData['releaseDate'])
                                : now(),
                        ]
                    );

                    if ($game->wasRecentlyCreated) {
                        $imported++;
                    } else {
                        $updated++;
                    }
                } catch (\Exception $e) {
                    $errors++;
                    $this->error("\nError importing game: " . ($gameData['title'] ?? 'Unknown') . " - " . $e->getMessage());
                }

                $bar->advance();
            }

            $bar->finish();
            $this->newLine(2);

            $this->info("✅ Import complete!");
            $this->info("   • Imported: {$imported} new games");
            $this->info("   • Updated: {$updated} existing games");
            if ($errors > 0) {
                $this->warn("   • Errors: {$errors}");
            }

            $this->newLine();
            $this->info('Total games in database: ' . Game::count());
            $this->info('Total categories in database: ' . Category::count());

            return 0;
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }

    /**
     * Get icon for category based on genre
     */
    private function getCategoryIcon(string $genre): string
    {
        $icons = [
            'MMORPG' => '🗡️',
            'Shooter' => '🔫',
            'Strategy' => '🧠',
            'MOBA' => '⚔️',
            'Racing' => '🏎️',
            'Sports' => '⚽',
            'Social' => '👥',
            'Sandbox' => '🏗️',
            'Battle Royale' => '🎯',
            'Card Game' => '🃏',
            'Fighting' => '🥊',
            'Action RPG' => '⚡',
            'Action' => '💥',
            'MMO' => '🌐',
            'MMOFPS' => '🎮',
            'MMOTPS' => '🎯',
            'Fantasy' => '🧙',
            'Sci-Fi' => '🚀',
            'Survival' => '🏕️',
            'Horror' => '👻',
            'Puzzle' => '🧩',
            'RPG' => '⚔️',
            'Adventure' => '🗺️',
            'Simulation' => '🎲',
            'Indie' => '🎨',
        ];

        return $icons[$genre] ?? '🎮';
    }

    /**
     * Determine genre from game title (basic keyword matching)
     */
    private function determineGenre(string $title): string
    {
        $title = strtolower($title);
        
        $patterns = [
            'RPG' => ['rpg', 'role playing'],
            'Shooter' => ['shooter', 'fps', 'warfare', 'combat', 'battlefield'],
            'Strategy' => ['strategy', 'civilization', 'total war'],
            'Racing' => ['racing', 'race', 'forza', 'need for speed'],
            'Sports' => ['sports', 'fifa', 'nba', 'football', 'basketball'],
            'Action' => ['action', 'assassin', 'hitman', 'tomb raider'],
            'Adventure' => ['adventure', 'quest', 'journey'],
            'Horror' => ['horror', 'evil', 'resident', 'silent hill'],
            'Puzzle' => ['puzzle', 'portal'],
            'Simulation' => ['simulator', 'tycoon', 'farming'],
            'Fighting' => ['fighter', 'mortal kombat', 'street fighter'],
        ];

        foreach ($patterns as $genre => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($title, $keyword)) {
                    return $genre;
                }
            }
        }

        return 'Action';
    }

    /**
     * Determine platform from game title or default to PC
     */
    private function determinePlatform(string $title): string
    {
        return 'PC (Windows)';
    }

    /**
     * Get store name from store ID
     */
    private function getStoreName(string $storeID): string
    {
        $stores = [
            '1' => 'Steam',
            '2' => 'GamersGate',
            '3' => 'GreenManGaming',
            '4' => 'Amazon',
            '5' => 'GameStop',
            '6' => 'Direct2Drive',
            '7' => 'GOG',
            '8' => 'Origin',
            '9' => 'Humble Store',
            '10' => 'Uplay',
            '11' => 'Fanatical',
            '13' => 'Gamesplanet',
            '15' => 'Epic Games',
            '21' => 'WinGameStore',
            '23' => 'GameBillet',
            '25' => 'Epic Games Store',
            '27' => 'Gamesload',
            '28' => 'IndieGala',
            '29' => 'Blizzard',
            '30' => 'Voidu',
            '31' => 'Razer',
        ];

        return $stores[$storeID] ?? 'PC Store';
    }
}
