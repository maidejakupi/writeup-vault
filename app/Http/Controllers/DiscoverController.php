<?php

namespace App\Http\Controllers;

use App\Models\Writeup;
use Illuminate\Http\Request;

class DiscoverController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $deck = Writeup::with('user')
            ->where('user_id', '!=', $user->id)
            ->whereDoesntHave('bookmarkedBy', fn ($query) => $query->where('users.id', $user->id))
            ->inRandomOrder()
            ->take(20)
            ->get()
            ->map(fn (Writeup $writeup) => [
                'id' => $writeup->id,
                'title' => $writeup->title,
                'category' => $writeup->category,
                'difficulty' => $writeup->difficulty,
                'platform' => $writeup->platform,
                'excerpt' => str($writeup->body)->limit(220)->toString(),
                'author' => $writeup->user->name,
                'reading_time' => $writeup->reading_time,
                'url' => route('writeups.show', $writeup),
                'bookmark_url' => route('bookmarks.store', $writeup),
            ]);

        $savedCount = $user->bookmarks()->count();

        return view('discover', compact('deck', 'savedCount'));
    }
}
