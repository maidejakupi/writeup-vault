<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Writeup;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Writeup $writeup)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:2|max:1000',
        ]);

        // make() fills only 'body', then we attach the logged-in user ourselves
        $comment = $writeup->comments()->make($validated);
        $comment->user()->associate($request->user());
        $comment->save();

        return redirect(route('writeups.show', $writeup) . '#comments')
            ->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $writeup = $comment->writeup;

        $comment->delete();

        return redirect(route('writeups.show', $writeup) . '#comments')
            ->with('success', 'Comment deleted.');
    }
}
