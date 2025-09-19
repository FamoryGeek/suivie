<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use Illuminate\Http\Request;

class FeedController extends Controller
{
     public function index()
    {
        $feeds = Feed::orderBy('nom')->paginate(10);
        return view('feeds.index', compact('feeds'));
    }

     public function create()
    {
        return view('feeds.create');
    }

     public function store(Request $request)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:feeds,nom',
            'unite' => 'nullable|string|max:50',
            'stock' => 'nullable|numeric|min:0'
        ]);

        Feed::create($validated);

        return redirect()->route('feeds.index')->with('success', 'Aliment ajouté avec succès.');
    }

     public function edit(Feed $feed)
    {
        return view('feeds.edit', compact('feed'));
    }

     public function update(Request $request, Feed $feed)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:feeds,nom,' . $feed->id,
            'unite' => 'nullable|string|max:50',
            'stock' => 'nullable|numeric|min:0'
        ]);

        $feed->update($validated);

        return redirect()->route('feeds.index')->with('success', 'Aliment mis à jour.');
    }

     public function destroy(Feed $feed)
    {
        $feed->delete();

        return redirect()->route('feeds.index')->with('success', 'Aliment supprimé.');
    }
}
