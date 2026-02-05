# Nexus Games Store - Quick Reference

## 🚀 Quick Start

```bash
# Terminal 1: Start Laravel
cd ~/Desktop/Work/games\ store
php artisan serve

# Terminal 2: Start Vite
cd ~/Desktop/Work/games\ store
npm run dev
```

**Visit:** http://localhost:8000

---

## 📍 Main URLs

| Page              | URL                        | Auth Required |
| ----------------- | -------------------------- | ------------- |
| Home / Games      | `/`                        | ❌            |
| Games List        | `/games`                   | ❌            |
| Game Detail       | `/games/{slug}`            | ❌            |
| Search/Filter     | `/games/filter`            | ❌            |
| Login             | `/login`                   | ❌            |
| Register          | `/register`                | ❌            |
| Dashboard         | `/dashboard`               | ✅            |
| Profile           | `/profile`                 | ✅            |
| **Admin**         |                            |               |
| Admin Dashboard   | `/admin/dashboard`         | 👮 Admin      |
| Manage Games      | `/admin/games`             | 👮 Admin      |
| Create Game       | `/admin/games/create`      | 👮 Admin      |
| Edit Game         | `/admin/games/{id}/edit`   | 👮 Admin      |
| Manage Categories | `/admin/categories`        | 👮 Admin      |
| Create Category   | `/admin/categories/create` | 👮 Admin      |

---

## 👥 Default Test Accounts

**Regular User**

```
Email: test@example.com
Password: password
```

**Admin User**

```
Email: admin@example.com
Password: password
```

To create admin via tinker:

```bash
php artisan tinker
User::where('email', 'test@example.com')->update(['is_admin' => true]);
```

---

## 🎨 Theme Colors

- **Background**: Gray-900 (#111827)
- **Card Background**: Gray-800 (#1f2937)
- **Primary Accent**: Purple-600 (#9333ea)
- **Hover Accent**: Purple-700 (#7e22ce)
- **Text Primary**: White (#ffffff)
- **Text Secondary**: Gray-300 (#d1d5db)

---

## 📁 Key Files to Know

**Routes**

- `routes/web.php` - All routes

**Controllers**

- `app/Http/Controllers/GameController.php` - Game listing & search
- `app/Http/Controllers/AdminController.php` - Admin CRUD
- `app/Http/Controllers/CommentController.php` - Reviews

**Models**

- `app/Models/Game.php`
- `app/Models/Category.php`
- `app/Models/Comment.php`
- `app/Models/User.php` (extended)

**Views**

- `resources/views/games/index.blade.php` - Game listing
- `resources/views/games/show.blade.php` - Game detail
- `resources/views/admin/dashboard.blade.php` - Admin home
- `resources/views/layouts/app.blade.php` - Main layout
- `resources/views/layouts/navigation.blade.php` - Header

---

## 🗄️ Database Tables

| Table        | Purpose                                |
| ------------ | -------------------------------------- |
| `users`      | Users with `is_admin` flag             |
| `categories` | Game categories (Action, Puzzle, etc.) |
| `games`      | Game listings with category FK         |
| `comments`   | User reviews with ratings (1-5 stars)  |

---

## 🛠️ Useful Artisan Commands

```bash
# Database
php artisan migrate                # Run pending migrations
php artisan migrate:refresh        # Reset database
php artisan db:seed               # Seed demo data
php artisan tinker                # Interactive PHP shell

# Code Generation
php artisan make:model {name}
php artisan make:controller {name}
php artisan make:migration {name}
php artisan make:middleware {name}
php artisan make:seeder {name}

# Utilities
php artisan route:list            # Show all routes
php artisan cache:clear           # Clear cache
php artisan view:clear            # Clear view cache
php artisan config:cache          # Cache config

# Reset
php artisan migrate:fresh         # Drop & recreate tables
php artisan tinker << 'EOF'        # Batch commands
User::truncate();
EOF
```

---

## 📝 Admin Panel Workflow

1. **Login** with admin account at `/login`
2. **Access Admin** - Click "Admin" in navbar → `/admin/dashboard`
3. **Manage Categories** - Add game categories with icons (emojis)
4. **Add Games** - Provide title, description, price, category, cover image
5. **View Analytics** - Dashboard shows stats and recent games
6. **Moderate Reviews** - Delete inappropriate comments

---

## 🔧 Configuration

**Tailwind CSS**

- `tailwind.config.js` - Colors, fonts, spacing

**App Settings**

- `.env` - Database, app name, debug mode
- `config/app.php` - App timezone, locale

**Database**

- SQLite: `database/database.sqlite` (auto-created)
- To use MySQL: Update `.env` and change migrations

---

## 🚨 Common Issues & Fixes

**Port 8000 already in use?**

```bash
lsof -ti:8000 | xargs kill -9
php artisan serve --port=8001
```

**Storage folder permissions?**

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage/app/public
```

**Database locked (SQLite)?**

```bash
php artisan migrate:fresh --seed
```

**Clear everything and start fresh?**

```bash
php artisan optimize:clear
php artisan migrate:fresh --seed
npm run build
```

---

## 💡 Feature Checklist

- ✅ User authentication (login/register/password reset)
- ✅ Admin authorization middleware
- ✅ Game CRUD (Create, Read, Update, Delete)
- ✅ Category management
- ✅ Search and filter games
- ✅ Review/comment system with ratings
- ✅ Image uploads for game covers
- ✅ Average rating calculation
- ✅ Responsive dark theme design
- ✅ Database seeding

---

## 📚 Learning Resources

- [Laravel Docs](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templates](https://laravel.com/docs/blade)
- [Tailwind CSS](https://tailwindcss.com)
- [Laravel Breeze](https://laravel.com/docs/breeze)

---

**Last Updated:** February 5, 2026 ✨
