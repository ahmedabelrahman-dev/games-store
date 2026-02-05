# 🎮 Nexus Games Store - Quick Command Reference

## Database Management

### Fetch Games from API

```bash
# Fetch 100 games
php artisan games:fetch --limit=100

# Fetch 200 games
php artisan games:fetch --limit=200

# Fetch all available games (500+)
php artisan games:fetch

# Refresh/update existing games
php artisan games:fetch --limit=200
# (Games with same api_id will be updated, not duplicated)
```

### Database Operations

```bash
# Reset database and seed categories
php artisan migrate:fresh --seed

# After reset, fetch games again
php artisan games:fetch --limit=200

# Check database status
php artisan db:show --counts

# Clear config cache (if database changes)
php artisan config:clear
php artisan config:cache
```

## Development Servers

### Start Servers

```bash
# Terminal 1 - Laravel
cd "/Users/ahmad/Desktop/Work/games store"
php artisan serve

# Terminal 2 - Vite (assets)
cd "/Users/ahmad/Desktop/Work/games store"
npm run dev
```

### Build for Production

```bash
npm run build
```

## Testing & Debugging

### Interactive Shell

```bash
php artisan tinker

# In tinker - Check games
Game::count();
Game::first();
Game::with('category')->latest()->take(5)->get();

# Check genres
Game::distinct()->pluck('genre');

# Check platforms
Game::distinct()->pluck('platform');
```

### View Routes

```bash
php artisan route:list
php artisan route:list --name=games
```

### Clear Caches

```bash
# Clear all caches
php artisan optimize:clear

# Individual caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## User Management

### Create Admin User

```bash
php artisan tinker

# Then in tinker:
$user = User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'is_admin' => true
]);
```

### Default Users (after seeding)

- **Test User**: test@example.com / password
- **Admin User**: admin@example.com / password

## URL Testing

### Public Pages

- Home: http://localhost:8000
- Games: http://localhost:8000/games
- Filter: http://localhost:8000/games/filter?genre=Shooter
- Search: http://localhost:8000/games/filter?search=battle

### Admin Pages (login as admin@example.com)

- Admin Dashboard: http://localhost:8000/admin/dashboard
- Manage Games: http://localhost:8000/admin/games
- Manage Categories: http://localhost:8000/admin/categories

### User Dashboard (any logged-in user)

- Dashboard: http://localhost:8000/dashboard
- Profile: http://localhost:8000/profile
- Settings: http://localhost:8000/settings

## Filter Examples

### By Genre

```
http://localhost:8000/games/filter?genre=Shooter
http://localhost:8000/games/filter?genre=MMORPG
http://localhost:8000/games/filter?genre=Battle+Royale
```

### By Platform

```
http://localhost:8000/games/filter?platform=PC+(Windows)
http://localhost:8000/games/filter?platform=Web+Browser
```

### By Search

```
http://localhost:8000/games/filter?search=battle
http://localhost:8000/games/filter?search=overwatch
```

### Combined Filters

```
http://localhost:8000/games/filter?genre=Shooter&platform=PC+(Windows)
http://localhost:8000/games/filter?search=battle&sort=popular
```

### Sorting

```
http://localhost:8000/games/filter?sort=latest
http://localhost:8000/games/filter?sort=popular
http://localhost:8000/games/filter?sort=title
http://localhost:8000/games/filter?sort=release_date
```

## Database Queries (Tinker)

```bash
php artisan tinker
```

### Count Records

```php
// Total games
Game::count();

// Total categories
Category::count();

// Games by genre
Game::where('genre', 'Shooter')->count();

// Games by platform
Game::where('platform', 'PC (Windows)')->count();
```

### Sample Data

```php
// Latest 5 games
Game::latest()->take(5)->get(['title', 'genre', 'platform']);

// All genres
Game::distinct()->pluck('genre')->sort();

// All platforms
Game::distinct()->pluck('platform')->sort();

// Games with most reviews
Game::withCount('comments')->orderBy('comments_count', 'desc')->take(10)->get();
```

### Specific Game

```php
// Find by ID
$game = Game::find(1);

// Find by slug
$game = Game::where('slug', 'overwatch-2-540')->first();

// With relationships
$game = Game::with('category', 'comments')->find(1);
```

## Maintenance

### Weekly Game Update

```bash
# Run weekly to get new games
cd "/Users/ahmad/Desktop/Work/games store"
php artisan games:fetch --limit=100
```

### Backup Database

```bash
# MySQL backup
mysqldump -u root -p -P 8889 game_store > backup_$(date +%Y%m%d).sql

# Restore backup
mysql -u root -p -P 8889 game_store < backup_20260205.sql
```

### View Logs

```bash
# Application logs
tail -f storage/logs/laravel.log

# View last 50 lines
tail -n 50 storage/logs/laravel.log
```

## Troubleshooting

### Game Images Not Loading

```bash
# Create storage link
php artisan storage:link
```

### Database Connection Error

```bash
# Check .env file
cat .env | grep DB_

# Test connection
php artisan tinker
DB::connection()->getPdo();
```

### Games Not Showing

```bash
# Check if games exist
php artisan tinker
Game::count();

# Re-fetch if needed
php artisan games:fetch --limit=100
```

### Filter Not Working

```bash
# Clear caches
php artisan optimize:clear

# Check routes
php artisan route:list --name=games
```

## Quick Stats

```bash
php artisan tinker --execute="
echo '=== Nexus Games Store Stats ===' . PHP_EOL;
echo 'Total Games: ' . \App\Models\Game::count() . PHP_EOL;
echo 'Total Categories: ' . \App\Models\Category::count() . PHP_EOL;
echo 'Total Users: ' . \App\Models\User::count() . PHP_EOL;
echo 'Total Reviews: ' . \App\Models\Comment::count() . PHP_EOL;
echo PHP_EOL;
echo 'Genres: ' . \App\Models\Game::distinct()->pluck('genre')->count() . PHP_EOL;
echo 'Platforms: ' . \App\Models\Game::distinct()->pluck('platform')->count() . PHP_EOL;
"
```

## FreeToGame API Reference

### Endpoints Used

```
All Games:          https://www.freetogame.com/api/games
By Category:        https://www.freetogame.com/api/games?category=shooter
By Platform:        https://www.freetogame.com/api/games?platform=pc
Game Details:       https://www.freetogame.com/api/game?id=452
```

### Rate Limiting

- No official rate limit documented
- Be respectful: limit to 500 games per fetch
- Run updates weekly, not every hour

## Environment Setup

### Requirements

- PHP 8.2+
- MySQL 8.0+ (running on port 8889)
- Composer
- Node.js & npm

### Installation (from scratch)

```bash
# Clone/navigate to project
cd "/Users/ahmad/Desktop/Work/games store"

# Install dependencies
composer install
npm install

# Copy environment
cp .env.example .env

# Generate key
php artisan key:generate

# Configure .env (already done)
DB_CONNECTION=mysql
DB_PORT=8889
DB_DATABASE=game_store

# Run migrations
php artisan migrate:fresh --seed

# Fetch games
php artisan games:fetch --limit=200

# Start servers
php artisan serve  # Terminal 1
npm run dev       # Terminal 2
```

---

## 🎉 Your Store is Ready!

Visit: **http://localhost:8000**

- ✅ 200 free-to-play games
- ✅ Advanced filtering system
- ✅ Search functionality
- ✅ User reviews & ratings
- ✅ Admin panel for management
- ✅ Real game data from FreeToGame API

Happy gaming! 🎮
