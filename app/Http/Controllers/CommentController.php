<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Game $game)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:5|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['game_id'] = $game->id;

        Comment::create($validated);

        return back()->with('success', 'Comment added successfully!');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully!');
    }
}
