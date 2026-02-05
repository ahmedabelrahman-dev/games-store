<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with('category', 'comments')
            ->latest()
            ->paginate(12);
        $categories = Category::all();
        
        // Get unique genres and platforms for filters
        $genres = Game::distinct()->pluck('genre')->filter()->sort()->values();
        $platforms = Game::distinct()->pluck('platform')->filter()->sort()->values();

        return view('games.index', compact('games', 'categories', 'genres', 'platforms'));
    }

    public function show($slug)
    {
        $game = Game::where('slug', $slug)
            ->with(['category', 'comments' => function ($query) {
                $query->latest();
            }, 'comments.user'])
            ->firstOrFail();

        $averageRating = $game->comments()->avg('rating') ?? 0;
        $commentCount = $game->comments()->count();

        return view('games.show', compact('game', 'averageRating', 'commentCount'));
    }

    public function filter(Request $request)
    {
        $query = Game::with('category', 'comments');

        // Filter by category (for backward compatibility)
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by genre
        if ($request->has('genre') && $request->genre) {
            $query->where('genre', $request->genre);
        }

        // Filter by platform
        if ($request->has('platform') && $request->platform) {
            $query->where('platform', $request->platform);
        }

        // Filter by price (free/paid)
        if ($request->has('price_type') && $request->price_type) {
            if ($request->price_type === 'free') {
                $query->where('price', 0);
            } elseif ($request->price_type === 'paid') {
                $query->where('price', '>', 0);
            }
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%")
                  ->orWhere('genre', 'like', "%{$search}%")
                  ->orWhere('developer', 'like', "%{$search}%")
                  ->orWhere('publisher', 'like', "%{$search}%");
            });
        }

        // Sort by
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'popular':
                $query->withCount('comments')->orderBy('comments_count', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'release_date':
                $query->orderBy('release_date', 'desc');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            default: // latest
                $query->latest();
                break;
        }

        $games = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        // Get unique genres and platforms for filters
        $genres = Game::distinct()->pluck('genre')->filter()->sort()->values();
        $platforms = Game::distinct()->pluck('platform')->filter()->sort()->values();

        return view('games.index', compact('games', 'categories', 'genres', 'platforms'));
    }

    public function randomGame()
    {
        $game = Game::inRandomOrder()->first();
        
        if (!$game) {
            return redirect()->route('games.index')->with('error', 'No games available');
        }
        
        return redirect()->route('games.show', $game->slug);
    }
}
