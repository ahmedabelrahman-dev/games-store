# Nexus Games Store - Setup & Usage Guide

## 🎮 Project Overview

**Nexus Games** is a modern game discovery and review platform built with Laravel 12, Tailwind CSS, and SQLite. It features a dark-themed UI with neon accents, complete admin dashboard for game management, and a full review system with ratings.

---

## ✅ What's Been Built

### 1. **Database Architecture**

- ✅ **Users Table** - Extended with `is_admin` boolean field for role management
- ✅ **Categories Table** - Game categories with icons (Action, Puzzle, Racing, Strategy, Adventure, RPG)
- ✅ **Games Table** - Full game listings with:
    - Title, slug (for URL-friendly routes)
    - Description, price (supports free games)
    - Cover images, category foreign key
    - Release dates and timestamps
- ✅ **Comments Table** - User reviews with:
    - 1-5 star ratings
    - Review text
    - User and game references

### 2. **Models & Relationships**

- ✅ **Category** - `hasMany` Games
- ✅ **Game** - `belongsTo` Category, `hasMany` Comments, calculated `average_rating`
- ✅ **User** - `hasMany` Comments, `is_admin` attribute
- ✅ **Comment** - `belongsTo` User and Game

### 3. **Controllers**

- ✅ **GameController** - Index (with pagination), show (game detail page), filter (search & category)
- ✅ **AdminController** - Dashboard, CRUD for games and categories (protected by admin middleware)
- ✅ **CommentController** - Store reviews and delete functionality (auth required)

### 4. **Routes**

- ✅ Public routes: `/games`, `/games/{slug}`, filtering
- ✅ Auth routes: Comment creation and deletion (requires authentication)
- ✅ Admin routes: `/admin/*` (protected by `IsAdmin` middleware)

### 5. **Middleware**

- ✅ **IsAdmin** - Validates user has `is_admin = true`, aborts with 403 otherwise

### 6. **Views**

- ✅ **Navigation** - Dark theme (gray-800 background), sticky header with branding
- ✅ **Games Index** - Hero section, search bar, category filter, responsive game grid
- ✅ **Game Detail** - Cover image, description, rating display, comments section with review form
- ✅ **Admin Dashboard** - Stats cards, navigation to management sections
- ✅ **Admin Games** - List all games with edit/delete options, create game button
- ✅ **Admin Games Create/Edit** - Form with image upload, validation
- ✅ **Admin Categories** - Manage game categories with CRUD operations

### 7. **Authentication**

- ✅ Laravel Breeze installed (Blade + Alpine.js)
- ✅ Built-in login, registration, password reset
- ✅ User profile management

### 8. **Styling**

- ✅ Tailwind CSS configured
- ✅ Dark theme (gray-900 backgrounds, purple accents)
- ✅ Responsive design (mobile-first)
- ✅ Neon purple accent color (#a855f7)

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- Node.js & npm
- SQLite (already configured)

### Initial Setup

1. **Install Dependencies** (already done)

    ```bash
    composer install
    npm install
    ```

2. **Run Migrations** (already done)

    ```bash
    php artisan migrate
    ```

3. **Seed Demo Data**
    ```bash
    php artisan db:seed
    ```
    This creates:
    - Test user: `test@example.com` / `password`
    - Admin user: `admin@example.com` / `password`
    - 6 game categories

### Start Development Servers

**Terminal 1: Laravel Server**

```bash
cd ~/Desktop/Work/games\ store
php artisan serve --host=localhost --port=8000
```

→ Visit: **http://localhost:8000**

**Terminal 2: Vite (Frontend Assets)**

```bash
cd ~/Desktop/Work/games\ store
npm run dev
```

→ Watches for CSS/JS changes

---

## 👨‍💼 Admin Access

### Create Admin User

```bash
php artisan tinker
User::create(['name' => 'Admin', 'email' => 'your@email.com', 'password' => bcrypt('password'), 'is_admin' => true]);
```

### Admin Panel

- **Dashboard**: `/admin/dashboard` - Overview stats
- **Games Management**: `/admin/games` - CRUD operations
- **Categories Management**: `/admin/categories` - Category CRUD

---

## 📝 Key Features

### Public Features

- 🔍 **Search & Filter** - Find games by title, category
- ⭐ **Reviews System** - Leave 1-5 star ratings with text reviews
- 📊 **Game Ratings** - View average ratings and comment count
- 📱 **Responsive Design** - Works on mobile, tablet, desktop

### Admin Features

- 🎮 **Game Management** - Add, edit, delete games
- 📸 **Image Upload** - Cover images (stored in `/storage/games/`)
- 🏷️ **Category Management** - Create and manage game categories
- 📈 **Dashboard Stats** - View total games, categories, recent additions
- 🔒 **Protected Routes** - Admin middleware prevents unauthorized access

---

## 🗂️ File Structure

```
/app
  /Http
    /Controllers
      - GameController.php        # Public game listing & filtering
      - AdminController.php       # Admin CRUD operations
      - CommentController.php     # Review handling
    /Middleware
      - IsAdmin.php              # Admin authorization
  /Models
    - Game.php                   # Game model with relationships
    - Category.php               # Category model
    - Comment.php                # Review/comment model
    - User.php                   # Extended with is_admin field

/database
  /migrations
    - create_categories_table
    - create_games_table
    - create_comments_table
  /seeders
    - CategorySeeder.php         # Demo categories
    - DatabaseSeeder.php         # Main seeder

/resources/views
  /games
    - index.blade.php            # Game listing with filters
    - show.blade.php             # Game detail & reviews
  /admin
    /games
      - index.blade.php          # Game management list
      - create.blade.php         # Create game form
      - edit.blade.php           # Edit game form
    /categories
      - index.blade.php          # Category management list
      - create.blade.php         # Create category form
      - edit.blade.php           # Edit category form
    - dashboard.blade.php        # Admin overview

/routes
  - web.php                      # All route definitions
```

---

## 🔐 Security Features

- ✅ CSRF protection on all forms
- ✅ Admin middleware authorization
- ✅ User authentication required for reviews
- ✅ Users can only delete their own comments (or admins can delete any)
- ✅ Password hashing with Laravel's built-in security
- ✅ Automatic slug generation for games (XSS prevention)

---

## 📦 Available Commands

```bash
# Start development
php artisan serve
npm run dev

# Database
php artisan migrate              # Run migrations
php artisan migrate:refresh      # Reset & rerun migrations
php artisan db:seed             # Seed demo data
php artisan tinker              # Interactive shell

# Make commands
php artisan make:controller NameController
php artisan make:model ModelName
php artisan make:migration migration_name
php artisan make:middleware MiddlewareName

# Clear/Cache
php artisan cache:clear
php artisan config:cache
php artisan view:clear
```

---

## 🎨 Customization Ideas

### Add to the Platform:

1. **Wishlists** - Users save games to play later
2. **User Reviews** - Helpful/unhelpful voting on comments
3. **Game Comparisons** - Compare specs of multiple games
4. **Filter by Price** - Range slider for pricing
5. **Featured Games** - Homepage spotlight section
6. **User Badges** - Reviewer badges for active users
7. **Email Notifications** - Alert users on review replies
8. **API Endpoints** - JSON API for mobile apps
9. **Advanced Search** - Filters by rating, release date, price
10. **Social Sharing** - Share games on social media

---

## 🐛 Troubleshooting

### Port Conflicts

```bash
# Kill process on port 8000
lsof -ti:8000 | xargs kill -9

# Use different port
php artisan serve --port=8001
```

### Storage Permissions

```bash
chmod -R 755 storage bootstrap/cache
chmod -R 777 storage/app/public
```

### Database Issues

```bash
# Reset everything
php artisan migrate:fresh --seed

# Check database
php artisan tinker
>>> \App\Models\Category::all()
```

---

## 📋 Testing Credentials

**Test User:**

- Email: `test@example.com`
- Password: `password`

**Admin User:**

- Email: `admin@example.com`
- Password: `password`

---

## 🎓 Next Steps

1. **Add Demo Games** - Use admin panel to add games
2. **Customize Styling** - Modify Tailwind colors in `config/tailwind.config.js`
3. **Add More Features** - Use the structured foundation to expand
4. **Deploy** - Consider Laravel Sail, Laravel Forge, or Vercel
5. **Database** - Switch from SQLite to MySQL/PostgreSQL for production

---

## 📞 Support

For questions about Laravel:

- [Laravel Documentation](https://laravel.com/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Laravel Breeze](https://laravel.com/docs/breeze)

---

**Built with ❤️ using Laravel 12 + Tailwind CSS**
