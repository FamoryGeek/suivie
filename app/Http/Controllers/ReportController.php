<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\DailyRecord;
use App\Models\Poule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $annee = $request->get('annee', date('Y'));
        $moisDebut = $request->get('mois_debut', 1);
        $moisFin = $request->get('mois_fin', 12);

        $rapportsMensuels = $this->getRapportsMensuels($annee, $moisDebut, $moisFin);
        $resumePeriode = $this->getResumePeriode($rapportsMensuels);

        return view('reports.index', compact('rapportsMensuels', 'resumePeriode', 'annee', 'moisDebut', 'moisFin'));
    }

    public function details(Request $request)
    {
        $mois = $request->get('mois', date('m'));
        $annee = $request->get('annee', date('Y'));

        $donneesQuotidiennes = $this->getDonneesQuotidiennes($mois, $annee);
        $statistiquesMois = $this->getStatistiquesMois($mois, $annee);

        return view('reports.details', compact('donneesQuotidiennes', 'statistiquesMois', 'mois', 'annee'));
    }

    public function exportPdf(Request $request)
    {
        $annee = $request->get('annee', date('Y'));
        $moisDebut = $request->get('mois_debut', 1);
        $moisFin = $request->get('mois_fin', 12);

        $rapportsMensuels = $this->getRapportsMensuels($annee, $moisDebut, $moisFin);
        $resumePeriode = $this->getResumePeriode($rapportsMensuels);

        $pdf = Pdf::loadView('reports.pdf', [
            'rapportsMensuels' => $rapportsMensuels,
            'resumePeriode' => $resumePeriode,
            'periode' => [
                'annee' => $annee,
                'mois_debut' => $moisDebut,
                'mois_fin' => $moisFin
            ],
            'dateGeneration' => Carbon::now()->format('d/m/Y H:i')
        ]);

        return $pdf->download("rapport-mensuel-{$annee}-{$moisDebut}-{$moisFin}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $annee = $request->get('annee', date('Y'));
        $moisDebut = $request->get('mois_debut', 1);
        $moisFin = $request->get('mois_fin', 12);

        $rapportsMensuels = $this->getRapportsMensuels($annee, $moisDebut, $moisFin);

        $filename = "rapport-mensuel-{$annee}-{$moisDebut}-{$moisFin}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($rapportsMensuels) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Mois', 'Année', 'Total Œufs', 'Consommation Totale (kg)',
                'Moyenne Œufs/Jour', 'Consommation/Poule/Jour (g)',
                'Taux Ponte Moyen (%)', 'Mortalité Totale'
            ]);

            foreach ($rapportsMensuels as $rapport) {
                fputcsv($file, [
                    $rapport->mois_nom,
                    $rapport->annee,
                    $rapport->total_oeufs,
                    $rapport->consommation_totale,
                    $rapport->moyenne_oeufs_jour,
                    $rapport->consommation_poule_jour,
                    $rapport->taux_ponte_moyen,
                    $rapport->mortalite_totale
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getRapportsMensuels($annee, $moisDebut, $moisFin)
    {
        $rapports = collect();

        for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
            $records = DailyRecord::whereYear('date', $annee)
                        ->whereMonth('date', $mois)
                        ->orderBy('date')
                        ->get();

            if ($records->count() === 0) continue;

            $totalOeufs = $records->sum('oeufs_collectes');
            $consommationTotale = $records->sum('consommation');
            $mortaliteTotale = $records->sum('mortalite');
            $joursDansMois = Carbon::create($annee, $mois, 1)->daysInMonth;

            // nombre de poules calculé au début du mois
            $premierJour = $records->first()->date;
            $nombrePoulesDebut = $this->getPoulesActuelles($premierJour);

            // moyenne journalière dynamique
            $tauxPonteMoyen = $records->avg(function($record) {
                $nombrePoules = $this->getPoulesActuelles($record->date);
                return $nombrePoules > 0
                    ? ($record->oeufs_collectes / $nombrePoules) * 100
                    : 0;
            });

            $rapports->push((object) [
                'mois' => $mois,
                'annee' => $annee,
                'mois_nom' => Carbon::create($annee, $mois, 1)->locale('fr')->monthName,
                'total_oeufs' => $totalOeufs,
                'consommation_totale' => $consommationTotale,
                'moyenne_oeufs_jour' => round($totalOeufs / $joursDansMois, 1),
                'consommation_poule_jour' => $nombrePoulesDebut > 0
                    ? round(($consommationTotale * 1000) / ($nombrePoulesDebut * $joursDansMois), 0)
                    : 0,
                'taux_ponte_moyen' => round($tauxPonteMoyen, 1),
                'mortalite_totale' => $mortaliteTotale,
                'nombre_poules' => $nombrePoulesDebut
            ]);
        }

        return $rapports;
    }

    private function getResumePeriode($rapportsMensuels)
    {
        return (object) [
            'total_oeufs_periode' => $rapportsMensuels->sum('total_oeufs'),
            'moyenne_taux_ponte' => round($rapportsMensuels->avg('taux_ponte_moyen'), 1),
            'total_consommation' => $rapportsMensuels->sum('consommation_totale'),
            'total_mortalite' => $rapportsMensuels->sum('mortalite_totale')
        ];
    }

private function getDonneesQuotidiennes($mois, $annee)
{
    $records = DailyRecord::with('poule')
                ->whereYear('date', $annee)
                ->whereMonth('date', $mois)
                ->orderBy('date')
                ->get();

    return $records->map(function ($record) {
        $nbPoules = $record->poule->nombre_poules ?? 0;
        $tauxPonte = $nbPoules > 0 ? round(($record->oeufs_collectes / $nbPoules) * 100, 1) : 0;
        $consoParPoule = $nbPoules > 0 ? round(($record->consommation * 1000) / $nbPoules) : 0;

        return (object) [
            'date' => $record->date,
            'date_formatee' => \Carbon\Carbon::parse($record->date)->format('d/m'),
            'jour_semaine' => \Carbon\Carbon::parse($record->date)->locale('fr')->dayName,
            'nombre_poules' => $nbPoules,
            'oeufs_collectes' => $record->oeufs_collectes,
            'taux_ponte' => $tauxPonte,
            'consommation' => $record->consommation,
            'consommation_par_poule' => $consoParPoule,
            'mortalite' => $record->mortalite,
            'observations' => $record->observations,
        ];
    });
}

private function buildGraphiques($donneesQuotidiennes)
{
    return [
        'oeufs' => [
            'labels' => $donneesQuotidiennes->pluck('date_formatee'),
            'values' => $donneesQuotidiennes->pluck('oeufs_collectes'),
        ],
        'tauxPonte' => [
            'labels' => $donneesQuotidiennes->pluck('date_formatee'),
            'values' => $donneesQuotidiennes->pluck('taux_ponte'),
        ],
    ];
}


    private function getStatistiquesMois($mois, $annee)
    {
        $records = $this->getDonneesQuotidiennes($mois, $annee);

        if ($records->count() === 0) {
            return (object) [
                'total_oeufs' => 0,
                'moyenne_quotidienne' => 0,
                'meilleur_jour' => 0,
                'taux_ponte_moyen' => 0,
                'total_consommation' => 0,
                'total_mortalite' => 0
            ];
        }

        return (object) [
            'total_oeufs' => $records->sum('oeufs_collectes'),
            'moyenne_quotidienne' => round($records->avg('oeufs_collectes'), 1),
            'meilleur_jour' => $records->max('oeufs_collectes'),
            'taux_ponte_moyen' => round($records->avg('taux_ponte_calcule'), 1),
            'total_consommation' => $records->sum('consommation'),
            'total_mortalite' => $records->sum('mortalite')
        ];
    }

    private function getPoulesActuelles($date)
    {
        $entrees = Poule::where('type', 'entree')->where('date', '<=', $date)->sum('nombre_poules');
        $sorties = Poule::where('type', 'sortie')->where('date', '<=', $date)->sum('nombre_poules');
        $mortalite = DailyRecord::where('date', '<', $date)->sum('mortalite');

        return ($entrees - $sorties) - $mortalite;
    }
}
