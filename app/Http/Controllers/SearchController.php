<?php

namespace App\Http\Controllers;

use App\Models\Writeup;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $query = trim($request->query('q', ''));

        if ($query === '') {
            return response()->json([]);
        }

        $results = Writeup::where('title', 'like', '%' . $query . '%')
            ->latest()
            ->take(6)
            ->get()
            ->map(fn (Writeup $writeup) => [
                'title' => $writeup->title,
                'meta' => $writeup->category . ' · ' . $writeup->difficulty,
                'url' => route('writeups.show', $writeup),
            ]);

        return response()->json($results);
    }
}
