<?php

namespace App\Http\Controllers;

use App\Models\Writeup;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function store(Request $request, Writeup $writeup)
    {
        // syncWithoutDetaching adds the bookmark, and does nothing if it already exists
        $request->user()->bookmarks()->syncWithoutDetaching([$writeup->id]);

        if ($request->wantsJson()) {
            return response()->json(['saved' => true]);
        }

        return back()->with('success', 'Writeup saved to your bookmarks.');
    }

    public function destroy(Request $request, Writeup $writeup)
    {
        $request->user()->bookmarks()->detach($writeup->id);

        if ($request->wantsJson()) {
            return response()->json(['saved' => false]);
        }

        return back()->with('success', 'Bookmark removed.');
    }
}
