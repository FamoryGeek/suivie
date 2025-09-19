<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use App\Models\FeedEntry;
use Illuminate\Http\Request;

class FeedEntryController extends Controller
{
    public function index()
    {
        $feedEntries = FeedEntry::with('feed')->orderBy('date', 'desc')->paginate(10);
        return view('feed_entries.index', compact('feedEntries'));
    }

    public function create()
    {
        $feeds = Feed::orderBy('nom')->get();
        return view('feed_entries.create', compact('feeds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'feed_id' => 'required|exists:feeds,id',
            'date' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:255'
        ]);

        $entry = FeedEntry::create($validated);
        $feed = $entry->feed;
        $feed->increment('stock', $entry->quantite);

        return redirect()->route('feed-entries.index')->with('success', 'Entrée d’aliment enregistrée.');
    }

    public function edit(FeedEntry $feedEntry)
    {
        $feeds = Feed::orderBy('nom')->get();
        return view('feed_entries.edit', compact('feedEntry', 'feeds'));
    }

    public function update(Request $request, FeedEntry $feedEntry)
    {
        $validated = $request->validate([
            'feed_id' => 'required|exists:feeds,id',
            'date' => 'required|date',
            'quantite' => 'required|numeric|min:0',
            'fournisseur' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:255'
        ]);

        $feedEntry->update($validated);
        

        return redirect()->route('feed-entries.index')->with('success', 'Entrée d’aliment mise à jour.');
    }

    public function destroy(FeedEntry $feedEntry)
    {
        $feedEntry->delete();
        return redirect()->route('feed-entries.index')->with('success', 'Entrée d’aliment supprimée.');
    }
}
