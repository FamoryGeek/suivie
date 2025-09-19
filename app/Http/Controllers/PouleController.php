<?php

namespace App\Http\Controllers;

use App\Models\Poule;
use Illuminate\Http\Request;

class PouleController extends Controller
{
    public function index()
    {
        $mouvements = Poule::orderBy('date', 'desc')->paginate(10);
        $totalEntrees = Poule::where('type', 'entree')->sum('nombre_poules');
    $totalSorties = Poule::where('type', 'sortie')->sum('nombre_poules');
    $totalMortalite = \App\Models\DailyRecord::sum('mortalite');

    return view('poules.index', compact('mouvements', 'totalEntrees', 'totalSorties', 'totalMortalite'));
    }

    public function create()
    {
        return view('poules.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'date' => 'required|date',
            'nombre_poules' => 'required|integer|min:1',
            'type' => 'required|in:entree,sortie',
            'motif' => 'nullable|string'
        ]);

        Poule::create($validated);

        return redirect()->route('poules.index')->with('success', 'Mouvement enregistré.');
    }

    public function destroy(Poule $poule)
    {
        $poule->delete();
        return redirect()->route('poules.index')->with('success', 'Mouvement supprimé.');
    }
}

