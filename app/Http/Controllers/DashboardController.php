<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', Carbon::now()->format('Y-m'));
        $selectedDate = Carbon::createFromFormat('Y-m', $selectedMonth);

        // Statistiques générales pour le mois sélectionné
        $totalOeufs = $this->getMonthlyEggs($selectedDate);
        $nombrePoules = 150;
        $tauxPonteMoyen = $this->getMonthlyLayingRate($selectedDate);
        $consommationTotale = $this->getMonthlyConsumption($selectedDate);
        $mortaliteTotale = $this->getMonthlyMortality($selectedDate);

        $dataOeufs = $this->getEggsChartData($selectedDate);
        $dataConsommation = $this->getConsumptionChartData($selectedDate);

        $dataAnnuel = $this->getAnnualData();
        $dataHebdomadaire = $this->getWeeklyData($selectedDate);
        $dataMensuel = $this->getMonthlyData();

        // Données pour graphique répartition aliments
        $dataRepartition = [
            'labels' => ['Pondeuse Standard', 'Blé', 'Maïs', 'Complément Calcium', 'Vitamines'],
            'values' => [45, 25, 15, 10, 5] // Pourcentages
        ];

        // Alertes stock faible (simulation)
        $alertesStock = [
            (object) ['nom' => 'Pondeuse Standard', 'stock_actuel' => 50, 'seuil_alerte' => 100],
            (object) ['nom' => 'Complément Calcium', 'stock_actuel' => 15, 'seuil_alerte' => 25]
        ];

        $availableMonths = $this->getAvailableMonths();

        return view('dashboard', compact(
            'totalOeufs',
            'nombrePoules',
            'tauxPonteMoyen',
            'consommationTotale',
            'mortaliteTotale',
            'dataOeufs',
            'dataConsommation',
            'dataRepartition',
            'dataAnnuel',
            'dataHebdomadaire',
            'dataMensuel',
            'alertesStock',
            'selectedMonth',
            'availableMonths'
        ));
    }

    private function getMonthlyEggs($date)
    {
        // Simulation basée sur le mois
        $baseEggs = 2450;
        $monthVariation = sin($date->month * pi() / 6) * 300;
        return round($baseEggs + $monthVariation);
    }

    private function getMonthlyLayingRate($date)
    {
        // Simulation du taux de ponte selon la saison
        $baseRate = 78.5;
        $seasonalVariation = cos($date->month * pi() / 6) * 8;
        return round($baseRate + $seasonalVariation, 1);
    }

    private function getMonthlyConsumption($date)
    {
        // Simulation consommation selon la température du mois
        $baseConsumption = 320;
        $monthVariation = abs(sin($date->month * pi() / 6)) * 50;
        return round($baseConsumption + $monthVariation);
    }

    private function getMonthlyMortality($date)
    {
        // Simulation mortalité (plus élevée en hiver)
        return $date->month >= 11 || $date->month <= 2 ? rand(4, 8) : rand(1, 4);
    }

    private function getEggsChartData($date)
    {
        $data = [
            'labels' => [],
            'values' => []
        ];

        $daysInMonth = $date->daysInMonth;
        $baseEggs = 80 + ($date->month % 4) * 10; // Variation saisonnière

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = $date->copy()->day($day);
            $data['labels'][] = $currentDate->format('d/m');

            // Variation selon le jour de la semaine et la saison
            $weekdayVariation = $currentDate->isWeekend() ? -10 : 0;
            $randomVariation = rand(-15, 15);
            $data['values'][] = max(0, $baseEggs + $weekdayVariation + $randomVariation);
        }

        return $data;
    }

    private function getConsumptionChartData($date)
    {
        $data = [
            'labels' => [],
            'values' => []
        ];

        $daysInMonth = $date->daysInMonth;
        $baseConsumption = 10 + ($date->month <= 3 || $date->month >= 11 ? 3 : 0); // Plus en hiver

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = $date->copy()->day($day);
            $data['labels'][] = $currentDate->format('d/m');
            $data['values'][] = $baseConsumption + rand(-2, 3);
        }

        return $data;
    }

    private function getAvailableMonths()
    {
        $months = [];
        $currentDate = Carbon::now();

        // Générer les 12 derniers mois
        for ($i = 11; $i >= 0; $i--) {
            $date = $currentDate->copy()->subMonths($i);
            $months[] = [
                'value' => $date->format('Y-m'),
                'label' => $date->format('F Y'),
                'label_fr' => $this->getMonthNameFr($date->month) . ' ' . $date->year
            ];
        }

        return $months;
    }

    private function getMonthNameFr($month)
    {
        $months = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];

        return $months[$month];
    }

    private function getAnnualData()
    {
        $currentYear = Carbon::now()->year;
        $data = [
            'oeufs' => [
                'labels' => [],
                'values' => []
            ],
            'consommation' => [
                'labels' => [],
                'values' => []
            ]
        ];

        for ($month = 1; $month <= 12; $month++) {
            $date = Carbon::create($currentYear, $month, 1);
            $data['oeufs']['labels'][] = $this->getMonthNameFr($month);
            $data['oeufs']['values'][] = $this->getMonthlyEggs($date);

            $data['consommation']['labels'][] = $this->getMonthNameFr($month);
            $data['consommation']['values'][] = $this->getMonthlyConsumption($date);
        }

        return $data;
    }

    private function getWeeklyData($selectedDate)
    {
        $data = [
            'oeufs' => [
                'labels' => [],
                'values' => []
            ],
            'consommation' => [
                'labels' => [],
                'values' => []
            ]
        ];

        // Obtenir les 4 semaines du mois
        $startOfMonth = $selectedDate->copy()->startOfMonth();
        $endOfMonth = $selectedDate->copy()->endOfMonth();

        $weekNumber = 1;
        $currentWeekStart = $startOfMonth->copy();

        while ($currentWeekStart->lte($endOfMonth)) {
            $currentWeekEnd = $currentWeekStart->copy()->addDays(6);
            if ($currentWeekEnd->gt($endOfMonth)) {
                $currentWeekEnd = $endOfMonth->copy();
            }

            $data['oeufs']['labels'][] = "Semaine $weekNumber";
            $data['oeufs']['values'][] = rand(450, 650); // Simulation œufs par semaine

            $data['consommation']['labels'][] = "Semaine $weekNumber";
            $data['consommation']['values'][] = rand(65, 85); // Simulation consommation par semaine

            $currentWeekStart->addWeek();
            $weekNumber++;

            if ($weekNumber > 5) break; // Maximum 5 semaines par mois
        }

        return $data;
    }

    private function getMonthlyData()
    {
        $data = [
            'oeufs' => [
                'labels' => [],
                'values' => []
            ],
            'consommation' => [
                'labels' => [],
                'values' => []
            ]
        ];

        // Générer les données des 12 derniers mois
        $currentDate = Carbon::now();
        for ($i = 11; $i >= 0; $i--) {
            $date = $currentDate->copy()->subMonths($i);
            $data['oeufs']['labels'][] = $this->getMonthNameFr($date->month) . ' ' . $date->year;
            $data['oeufs']['values'][] = $this->getMonthlyEggs($date);

            $data['consommation']['labels'][] = $this->getMonthNameFr($date->month) . ' ' . $date->year;
            $data['consommation']['values'][] = $this->getMonthlyConsumption($date);
        }

        return $data;
    }
}
