# ⚡ Nexus Games - Command Cheat Sheet

## 🚀 Quick Start Commands

```bash
# Navigate to project
cd ~/Desktop/Work/"games store"

# Start development (2 terminals needed)
# Terminal 1: Laravel Server
php artisan serve --host=localhost --port=8000

# Terminal 2: Frontend Assets
npm run dev

# Seed database with demo data
php artisan db:seed

# Open interactive shell
php artisan tinker
```

---

## 🗄️ Database Commands

```bash
# Run all pending migrations
php artisan migrate

# Create new migration file
php artisan make:migration create_table_name

# Run migrations with rollback confirmation
php artisan migrate --force

# Rollback last batch of migrations
php artisan migrate:rollback

# Rollback all migrations
php artisan migrate:reset

# Reset and re-run all migrations
php artisan migrate:refresh

# Reset and re-run migrations with seeding
php artisan migrate:fresh --seed

# Seed database
php artisan db:seed

# Seed specific seeder
php artisan db:seed --class=CategorySeeder

# Show migration status
php artisan migrate:status

# View database records (in tinker)
php artisan tinker
>>> User::all()
>>> Game::with('category', 'comments')->first()
>>> Category::count()
```

---

## 🛠️ Make/Generate Commands

```bash
# Create Model
php artisan make:model ModelName

# Create Model with migration
php artisan make:model ModelName -m

# Create Controller
php artisan make:controller ControllerName

# Create Controller with model binding
php artisan make:controller ControllerName -m ModelName

# Create Migration
php artisan make:migration create_table_name

# Create Middleware
php artisan make:middleware MiddlewareName

# Create Seeder
php artisan make:seeder SeederName

# Create Factory
php artisan make:factory ModelNameFactory

# Create Request (Form Request)
php artisan make:request FormRequestName

# Create Resource (API)
php artisan make:resource ResourceName

# Create Event
php artisan make:event EventName

# Create Listener
php artisan make:listener ListenerName

# Create Command
php artisan make:command CommandName

# Create Job
php artisan make:job JobName

# Create Mail
php artisan make:mail MailClassName
```

---

## 🔍 Routing & View Commands

```bash
# List all routes
php artisan route:list

# List routes with details
php artisan route:list -v

# List routes for specific controller
php artisan route:list --controller=GameController

# Cache routes (production)
php artisan route:cache

# Clear route cache
php artisan route:clear

# View routes in verbose format
php artisan route:list -v
```

---

## 🧹 Cleaning & Cache Commands

```bash
# Clear all caches
php artisan optimize:clear

# Clear application cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear view cache
php artisan view:clear

# Clear route cache
php artisan route:clear

# Cache config
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
php artisan optimize
```

---

## 📦 Composer Commands

```bash
# Install dependencies
composer install

# Update dependencies
composer update

# Update specific package
composer update package/name

# Install specific package
composer require vendor/package

# Remove package
composer remove vendor/package

# Dump autoloader
composer dump-autoload

# Check for outdated packages
composer outdated

# Show installed packages
composer show

# Show specific package info
composer show vendor/package
```

---

## 📁 npm / Frontend Commands

```bash
# Install dependencies
npm install

# Start development server (watch mode)
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview

# Run linter (if configured)
npm run lint

# Install specific package
npm install package-name

# Install dev dependency
npm install --save-dev package-name

# Remove package
npm uninstall package-name

# Update packages
npm update
```

---

## 🔐 Authentication & Admin Commands

```bash
# Create new user (via tinker)
php artisan tinker
>>> User::create(['name' => 'Name', 'email' => 'email@test.com', 'password' => bcrypt('password'), 'is_admin' => false]);

# Make user admin
php artisan tinker
>>> User::where('email', 'user@email.com')->update(['is_admin' => true]);

# Remove admin status
php artisan tinker
>>> User::where('email', 'user@email.com')->update(['is_admin' => false]);

# Delete user
php artisan tinker
>>> User::where('email', 'user@email.com')->delete();
```

---

## 🗂️ File & Storage Commands

```bash
# Create symbolic link for storage
php artisan storage:link

# Create storage link (if above fails)
symlink("storage/app/public", "public/storage");

# Clear storage (cache, logs, etc)
rm -rf storage/framework/cache/*
rm -rf storage/logs/*

# Fix storage permissions
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage/app/public
```

---

## 🧪 Testing Commands

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test tests/Feature/GameTest.php

# Run tests with coverage
php artisan test --coverage

# Run feature tests only
php artisan test --testsuite=Feature

# Run unit tests only
php artisan test --testsuite=Unit

# Run tests in parallel
php artisan test --parallel
```

---

## 🐛 Debugging Commands

```bash
# Open tinker (REPL)
php artisan tinker

# Generate app key
php artisan key:generate

# Publish config files
php artisan vendor:publish

# Clear compiled files
php artisan clear-compiled

# List all artisan commands
php artisan list

# Help for specific command
php artisan help migrate

# Show Laravel version
php artisan --version

# Check Laravel installation
php artisan about
```

---

## 📊 Admin Panel Commands

```bash
# Grant admin to user
php artisan tinker
>>> User::where('id', 1)->update(['is_admin' => true]);

# List all admins
php artisan tinker
>>> User::where('is_admin', true)->get();

# Count games
php artisan tinker
>>> Game::count();

# Count categories
php artisan tinker
>>> Category::count();

# Count reviews
php artisan tinker
>>> Comment::count();

# View game with highest rating
php artisan tinker
>>> Game::with('comments')->get()->sortByDesc(fn($g) => $g->comments()->avg('rating'))->first();
```

---

## 🔧 Development Server Commands

```bash
# Start Laravel dev server
php artisan serve

# Start on specific port
php artisan serve --port=8001

# Start on specific host
php artisan serve --host=0.0.0.0

# Start with multiple workers
php artisan serve --workers=4

# Start Vite dev server
npm run dev

# Build assets
npm run build

# Tinker (interactive shell)
php artisan tinker
```

---

## 🚀 Deployment Commands

```bash
# Prepare for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Run migrations on production
php artisan migrate --force

# Seed production database
php artisan db:seed --force

# Clear all caches
php artisan optimize:clear

# Create storage link
php artisan storage:link

# Check application status
php artisan up
php artisan down

# Put app in maintenance mode
php artisan down --message="Upgrading database" --retry=60

# Bring app back online
php artisan up
```

---

## 📝 Useful Tinker Examples

```bash
php artisan tinker

# View users
>>> User::all()
>>> User::where('is_admin', true)->get()
>>> User::find(1)

# View games with relationships
>>> Game::with('category', 'comments')->get()
>>> Game::where('price', '>', 20)->get()
>>> Game::whereHas('comments', fn($q) => $q->where('rating', 5))->get()

# View categories
>>> Category::with('games')->get()
>>> Category::count()

# View comments
>>> Comment::with('user', 'game')->get()
>>> Comment::where('rating', 5)->get()

# Create data
>>> Category::create(['name' => 'Action', 'icon' => '⚔️'])
>>> User::create(['name' => 'John', 'email' => 'john@test.com', 'password' => bcrypt('password')])

# Update data
>>> User::find(1)->update(['is_admin' => true])
>>> Game::find(1)->update(['price' => 29.99])

# Delete data
>>> User::find(2)->delete()
>>> Comment::where('rating', 1)->delete()

# Statistics
>>> User::count()
>>> Game::count()
>>> Comment::count()
>>> Game::avg('price')

# Average rating for game
>>> Game::find(1)->comments()->avg('rating')

# Recent games
>>> Game::latest()->take(5)->get()

# Count games per category
>>> Category::withCount('games')->get()
```

---

## 🆘 Troubleshooting Commands

```bash
# Check Laravel version
php artisan --version

# Check application status
php artisan about

# List configuration values
php artisan config:show

# Check all routes
php artisan route:list

# Verify migrations
php artisan migrate:status

# Reset everything
php artisan migrate:fresh --seed

# Remove and reinstall dependencies
composer install --no-dev
rm -rf vendor
composer install

# Clear everything
php artisan optimize:clear
npm cache clean --force
rm -rf node_modules
npm install
```

---

## 📱 Port Management

```bash
# Kill process on port 8000
lsof -ti:8000 | xargs kill -9

# Kill process on port 5173 (Vite)
lsof -ti:5173 | xargs kill -9

# List processes on specific port
lsof -i :8000

# Use different port
php artisan serve --port=8001
npm run dev -- --port 5174
```

---

## 🎯 Common Workflows

### Fresh Start

```bash
php artisan migrate:fresh --seed
php artisan cache:clear
npm run dev
php artisan serve
```

### Before Production

```bash
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
php artisan optimize
```

### Debug Issue

```bash
php artisan optimize:clear
php artisan migrate:refresh --seed
tail -f storage/logs/laravel.log
php artisan tinker
```

### Add New Feature

```bash
php artisan make:model Feature -m
php artisan make:controller FeatureController
# Edit migration, run: php artisan migrate
# Create routes in routes/web.php
# Create views in resources/views/
```

---

## 🔐 Important Files to Keep Safe

```
.env                    # Environment config (credentials)
database/               # All migrations and seeders
app/                    # All application code
resources/views/        # All view files
routes/web.php          # Route definitions
composer.json           # PHP dependencies
package.json            # Frontend dependencies
```

---

## 📞 Quick Help

```bash
# Get help for any command
php artisan help [command]

# List all available commands
php artisan list

# Show Laravel info
php artisan about

# Check config
php artisan config:show [key]
```

---

**Save this file for quick reference!** 📌

Print it or bookmark it for easy access during development.

---

**Happy coding!** 🚀✨
