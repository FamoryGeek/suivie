<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use App\Models\Poule;
use App\Models\DailyRecord;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DailyRecordController extends Controller
{
    public function index()
    {
        $dailyRecords = DailyRecord::with('feeds')->orderBy('date', 'desc')->paginate(10);

        // On calcule pour chaque record le nombre de poules réelles
        foreach ($dailyRecords as $record) {
            $record->nombre_poules_calcule = $this->getPoulesActuelles($record->date);
            $record->taux_ponte_calcule = $record->nombre_poules_calcule > 0
                ? min(100, ($record->oeufs_collectes / $record->nombre_poules_calcule) * 100)
                : 0;
        }

        return view('daily_records.index', compact('dailyRecords'));
    }

    public function create()
    {
        $feeds = Feed::all();
        $date = now()->toDateString();
        $nombrePoules = $this->getPoulesActuelles($date);

        return view('daily_records.create', compact('feeds', 'nombrePoules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:daily_records,date',
            'oeufs_collectes' => 'required|integer|min:0',
            'mortalite' => 'nullable|integer|min:0',
            'observations' => 'nullable|string|min:2',
            'feeds' => 'required|array',
            'feeds.*' => 'integer|min:0'
        ]);

        $nombrePoules = $this->getPoulesActuelles($validated['date']);
        $mortalite = $validated['mortalite'] ?? 0;

        if ($mortalite > $nombrePoules) {
            return back()->withErrors(['mortalite' => 'La mortalité ne peut pas dépasser le nombre de poules présentes.'])->withInput();
        }

        $tauxPonte = $nombrePoules > 0
            ? min(100, ($validated['oeufs_collectes'] / $nombrePoules) * 100)
            : 0;

        $lastPoule = Poule::where('date', '<=', $validated['date'])
            ->orderBy('date', 'desc')
            ->first();

        if (!$lastPoule) {
            return back()->withErrors(['date' => 'Aucun mouvement de poules trouvé avant cette date.']);
        }

        $daily = DailyRecord::create([
            'date' => $validated['date'],
            'poule_id' => $lastPoule->id,
            'oeufs_collectes' => $validated['oeufs_collectes'],
            'mortalite' => $mortalite,
            'consommation' => array_sum($validated['feeds']),
            'taux_ponte' => $tauxPonte,
            'observations' => $validated['observations'] ?? null,
        ]);

        foreach ($validated['feeds'] as $feedId => $quantite) {
            if ($quantite > 0) {
                $daily->feeds()->attach($feedId, ['quantite' => $quantite]);
                Feed::find($feedId)->decrement('stock', $quantite);
            }
        }

        return redirect()->route('daily-records.index')
            ->with('success', 'Enregistrement ajouté avec succès.');
    }

    public function edit(DailyRecord $dailyRecord)
    {
        $feeds = Feed::all();
        $selectedFeeds = $dailyRecord->feeds->pluck('pivot.quantite', 'id')->toArray();
        $nombrePoules = $this->getPoulesActuelles($dailyRecord->date);

        return view('daily_records.edit', compact('dailyRecord', 'feeds', 'selectedFeeds', 'nombrePoules'));
    }

    public function update(Request $request, DailyRecord $dailyRecord)
    {
        $validated = $request->validate([
            'date' => 'required|date|unique:daily_records,date,' . $dailyRecord->id,
            'oeufs_collectes' => 'required|integer|min:0',
            'mortalite' => 'nullable|integer|min:0',
            'observations' => 'nullable|string',
            'feeds' => 'required|array',
            'feeds.*' => 'integer|min:0'
        ]);

        $nombrePoules = $this->getPoulesActuelles($validated['date']);
        $mortalite = $validated['mortalite'] ?? 0;

        if ($mortalite > $nombrePoules) {
            return back()->withErrors(['mortalite' => 'La mortalité ne peut pas dépasser le nombre de poules présentes.'])->withInput();
        }

        $tauxPonte = $nombrePoules > 0
            ? min(100, ($validated['oeufs_collectes'] / $nombrePoules) * 100)
            : 0;

        $dailyRecord->update([
            'date' => $validated['date'],
            'oeufs_collectes' => $validated['oeufs_collectes'],
            'mortalite' => $mortalite,
            'consommation' => array_sum($validated['feeds']),
            'taux_ponte' => $tauxPonte,
            'observations' => $validated['observations'] ?? null,
        ]);

        $syncData = [];
        foreach ($validated['feeds'] as $feedId => $quantite) {
            $oldQuantite = $dailyRecord->feeds()->where('feed_id', $feedId)->first()?->pivot->quantite ?? 0;

            $feed = Feed::find($feedId);
            $feed->increment('stock', $oldQuantite);

            if ($quantite > 0) {
                $syncData[$feedId] = ['quantite' => $quantite];
                $feed->decrement('stock', $quantite);
            }
        }
        $dailyRecord->feeds()->sync($syncData);

        return redirect()->route('daily-records.index')->with('success', 'Enregistrement mis à jour.');
    }

    public function destroy(DailyRecord $dailyRecord)
    {
        $dailyRecord->delete();
        return redirect()->route('daily-records.index')->with('success', 'Enregistrement supprimé.');
    }

    private function getPoulesActuelles($date)
    {
        $entrees = Poule::where('type', 'entree')->where('date', '<=', $date)->sum('nombre_poules');
        $sorties = Poule::where('type', 'sortie')->where('date', '<=', $date)->sum('nombre_poules');
        $mortalite = DailyRecord::where('date', '<', $date)->sum('mortalite');

        return max(0, ($entrees - $sorties) - $mortalite);
    }
}
