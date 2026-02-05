<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $totalGames = Game::count();
        $totalCategories = Category::count();
        $recentGames = Game::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalGames', 'totalCategories', 'recentGames'));
    }

    public function games()
    {
        $games = Game::with('category')->paginate(15);
        return view('admin.games.index', compact('games'));
    }

    public function createGame()
    {
        $categories = Category::all();
        return view('admin.games.create', compact('categories'));
    }

    public function storeGame(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('games', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        Game::create($validated);

        return redirect()->route('admin.games')->with('success', 'Game created successfully!');
    }

    public function editGame(Game $game)
    {
        $categories = Category::all();
        return view('admin.games.edit', compact('game', 'categories'));
    }

    public function updateGame(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'release_date' => 'nullable|date',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('games', 'public');
        }

        $validated['slug'] = Str::slug($validated['title']);

        $game->update($validated);

        return redirect()->route('admin.games')->with('success', 'Game updated successfully!');
    }

    public function deleteGame(Game $game)
    {
        $game->delete();
        return redirect()->route('admin.games')->with('success', 'Game deleted successfully!');
    }

    public function categories()
    {
        $categories = Category::withCount('games')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function createCategory()
    {
        return view('admin.categories.create');
    }

    public function storeCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'icon' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories')->with('success', 'Category created successfully!');
    }

    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'icon' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories')->with('success', 'Category updated successfully!');
    }

    public function deleteCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully!');
    }
}
