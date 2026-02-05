#!/bin/bash

# 🎮 NEXUS GAMES STORE - QUICK START SCRIPT
# This script automates the setup process

echo "🎮 Nexus Games Store - Setup Script"
echo "===================================="
echo ""

# Navigate to project
cd ~/Desktop/Work/"games store" || exit 1
echo "✅ Changed to project directory"

# Check if dependencies are installed
if [ ! -d "vendor" ]; then
    echo "📦 Installing PHP dependencies..."
    composer install
    echo "✅ PHP dependencies installed"
else
    echo "✅ PHP dependencies already installed"
fi

if [ ! -d "node_modules" ]; then
    echo "📦 Installing Node dependencies..."
    npm install
    echo "✅ Node dependencies installed"
else
    echo "✅ Node dependencies already installed"
fi

# Generate key if not exists
if ! grep -q "APP_KEY=base64:" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate
    echo "✅ Application key generated"
fi

# Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force
echo "✅ Migrations completed"

# Seed database
echo "🌱 Seeding database..."
php artisan db:seed
echo "✅ Database seeded"

# Clear caches
echo "🧹 Clearing caches..."
php artisan optimize:clear
echo "✅ Caches cleared"

echo ""
echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                    ✅ SETUP COMPLETE!                          ║"
echo "╠════════════════════════════════════════════════════════════════╣"
echo "║                                                                ║"
echo "║  Start Development:                                           ║"
echo "║                                                                ║"
echo "║  Terminal 1: php artisan serve                               ║"
echo "║  Terminal 2: npm run dev                                     ║"
echo "║                                                                ║"
echo "║  Visit: http://localhost:8000                                 ║"
echo "║                                                                ║"
echo "║  Test Accounts:                                               ║"
echo "║  - User: test@example.com (password)                         ║"
echo "║  - Admin: admin@example.com (password)                       ║"
echo "║                                                                ║"
echo "║  Documentation:                                               ║"
echo "║  - README.md - Project overview                              ║"
echo "║  - SETUP_GUIDE.md - Detailed setup                           ║"
echo "║  - QUICK_REFERENCE.md - Quick reference                      ║"
echo "║  - COMMAND_CHEAT_SHEET.md - Useful commands                  ║"
echo "║                                                                ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

echo "To get started, run:"
echo ""
echo "  # Terminal 1:"
echo "  cd ~/Desktop/Work/\"games store\""
echo "  php artisan serve"
echo ""
echo "  # Terminal 2 (in new terminal):"
echo "  cd ~/Desktop/Work/\"games store\""
echo "  npm run dev"
echo ""
echo "Then visit: http://localhost:8000"
echo ""
