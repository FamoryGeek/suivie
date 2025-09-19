<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MonthlyReportsExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    protected $rapportsMensuels;

    public function __construct($rapportsMensuels)
    {
        $this->rapportsMensuels = $rapportsMensuels;
    }

    public function collection()
    {
        return $this->rapportsMensuels->map(function ($rapport) {
            return [
                'mois' => $rapport->mois_nom . ' ' . $rapport->annee,
                'total_oeufs' => number_format($rapport->total_oeufs, 0, ',', ' '),
                'consommation_totale' => number_format($rapport->consommation_totale, 1, ',', ' ') . ' kg',
                'moyenne_oeufs_jour' => number_format($rapport->moyenne_oeufs_jour, 1, ',', ' '),
                'consommation_poule_jour' => number_format($rapport->consommation_poule_jour, 0, ',', ' ') . ' g',
                'taux_ponte_moyen' => number_format($rapport->taux_ponte_moyen, 1, ',', ' ') . '%',
                'mortalite_totale' => $rapport->mortalite_totale
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Mois',
            'Total Œufs',
            'Consommation Totale (kg)',
            'Moyenne Œufs/jour',
            'Conso Moyenne/poule/jour (g)',
            'Taux de Ponte Moyen (%)',
            'Mortalité Totale'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style pour l'en-tête
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
            // Style pour toutes les cellules
            'A:G' => [
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC']
                    ]
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Rapports';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 15,
            'C' => 25,
            'D' => 20,
            'E' => 30,
            'F' => 25,
            'G' => 18
        ];
    }
}
