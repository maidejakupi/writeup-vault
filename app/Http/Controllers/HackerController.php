<?php

namespace App\Http\Controllers;

use App\Models\User;

class HackerController extends Controller
{
    public function show(User $user)
    {
        $writeups = $user->writeups()
            ->with('user')
            ->latest()
            ->paginate(6);

        $byCategory = $user->writeups()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        return view('hackers.show', compact('user', 'writeups', 'byCategory'));
    }
}
