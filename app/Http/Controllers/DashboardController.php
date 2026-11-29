<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $writeups = $user->writeups()
            ->latest()
            ->paginate(6);

        $saved = $user->bookmarks()
            ->with('user')
            ->orderByPivot('created_at', 'desc')
            ->get();

        return view('dashboard', compact('writeups', 'saved'));
    }
}
