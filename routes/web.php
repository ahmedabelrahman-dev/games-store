<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [GameController::class, 'index'])->name('home');
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/filter', [GameController::class, 'filter'])->name('games.filter');
Route::get('/games/random', [GameController::class, 'randomGame'])->name('games.random');
Route::get('/games/{slug}', [GameController::class, 'show'])->name('games.show');

// Comment routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::post('/games/{game}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Games management
    Route::get('/games', [AdminController::class, 'games'])->name('games');
    Route::get('/games/create', [AdminController::class, 'createGame'])->name('games.create');
    Route::post('/games', [AdminController::class, 'storeGame'])->name('games.store');
    Route::get('/games/{game}/edit', [AdminController::class, 'editGame'])->name('games.edit');
    Route::patch('/games/{game}', [AdminController::class, 'updateGame'])->name('games.update');
    Route::delete('/games/{game}', [AdminController::class, 'deleteGame'])->name('games.delete');
    
    // Categories management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
    Route::patch('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.delete');
});

// Dashboard (user)
Route::get('/dashboard', function () {
    $recentGames = Game::with('category')->latest()->take(4)->get();
    $recentReviews = Comment::with('game')
        ->where('user_id', Auth::id())
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', [
        'totalGames' => Game::count(),
        'totalCategories' => Category::count(),
        'totalReviews' => Comment::count(),
        'userReviews' => Comment::where('user_id', Auth::id())->count(),
        'recentGames' => $recentGames,
        'recentReviews' => $recentReviews,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/settings', function () {
        return view('settings');
    })->name('settings');

    Route::post('/settings', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'theme' => 'nullable|in:dark,light',
            'email_notifications' => 'nullable|boolean',
            'review_updates' => 'nullable|boolean',
        ]);

        session([
            'theme' => $request->input('theme', 'dark'),
            'email_notifications' => (bool) $request->input('email_notifications', false),
            'review_updates' => (bool) $request->input('review_updates', false),
        ]);

        return back()->with('status', 'settings-updated');
    })->name('settings.update');
});

require __DIR__.'/auth.php';
