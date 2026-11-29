<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Writeup;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        // Logged-in users skip the landing page
        if ($request->user()) {
            return redirect()->route('writeups.index');
        }

        $stats = [
            'writeups' => Writeup::count(),
            'authors' => User::count(),
            'categories' => Writeup::distinct()->count('category'),
        ];

        $preview = Writeup::with('user')
            ->latest()
            ->take(3)
            ->get();

        return view('landing', compact('stats', 'preview'));
    }
}
