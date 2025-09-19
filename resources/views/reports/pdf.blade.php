<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport Mensuel - Élevage Poules Pondeuses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 20px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background: #4472C4;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        
        .title {
            font-size: 24px;
            font-weight: bold;
            color: #4472C4;
            margin: 10px 0;
        }
        
        .subtitle {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        
        .generation-date {
            font-size: 10px;
            color: #999;
        }
        
        .periode-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        th {
            background-color: #4472C4;
            color: white;
            padding: 12px 8px;
            text-align: center;
            font-weight: bold;
            border: 1px solid #ddd;
        }
        
        td {
            padding: 10px 8px;
            text-align: center;
            border: 1px solid #ddd;
        }
        
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        tr:hover {
            background-color: #e9ecef;
        }
        
        .resume {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .resume h3 {
            color: #4472C4;
            margin-top: 0;
            text-align: center;
        }
        
        .resume-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            text-align: center;
        }
        
        .resume-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .resume-value {
            font-size: 18px;
            font-weight: bold;
            color: #4472C4;
        }
        
        .resume-label {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🐔</div>
        <div class="title">Rapport Mensuel - Élevage Poules Pondeuses</div>
        <div class="subtitle">Analyse de Performance</div>
        <div class="generation-date">Généré le {{ $dateGeneration }}</div>
    </div>

    <div class="periode-info">
        <strong>Période analysée :</strong> 
        @if($periode['mois_debut'] == $periode['mois_fin'])
            {{ DateTime::createFromFormat('!m', $periode['mois_debut'])->format('F') }} {{ $periode['annee'] }}
        @else
            {{ DateTime::createFromFormat('!m', $periode['mois_debut'])->format('F') }} - 
            {{ DateTime::createFromFormat('!m', $periode['mois_fin'])->format('F') }} {{ $periode['annee'] }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>Mois</th>
                <th>Total Œufs</th>
                <th>Consommation Totale (kg)</th>
                <th>Moyenne Œufs/jour</th>
                <th>Conso Moyenne/poule/jour (g)</th>
                <th>Taux de Ponte Moyen (%)</th>
                <th>Mortalité Totale</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rapportsMensuels as $rapport)
            <tr>
                <td><strong>{{ $rapport->mois_nom }} {{ $rapport->annee }}</strong></td>
                <td>{{ number_format($rapport->total_oeufs, 0, ',', ' ') }}</td>
                <td>{{ number_format($rapport->consommation_totale, 1, ',', ' ') }}</td>
                <td>{{ number_format($rapport->moyenne_oeufs_jour, 1, ',', ' ') }}</td>
                <td>{{ number_format($rapport->consommation_poule_jour, 0, ',', ' ') }}</td>
                <td>{{ number_format($rapport->taux_ponte_moyen, 1, ',', ' ') }}%</td>
                <td>{{ $rapport->mortalite_totale }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7">Aucune donnée disponible pour cette période</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($rapportsMensuels->count() > 0)
    <div class="resume">
        <h3>Résumé de la Période</h3>
        <div class="resume-grid">
            <div class="resume-item">
                <div class="resume-value">{{ number_format($resumePeriode->total_oeufs_periode, 0, ',', ' ') }}</div>
                <div class="resume-label">Total Œufs</div>
            </div>
            <div class="resume-item">
                <div class="resume-value">{{ number_format($resumePeriode->moyenne_taux_ponte, 1, ',', ' ') }}%</div>
                <div class="resume-label">Taux Ponte Moyen</div>
            </div>
            <div class="resume-item">
                <div class="resume-value">{{ number_format($resumePeriode->total_consommation, 0, ',', ' ') }} kg</div>
                <div class="resume-label">Consommation Totale</div>
            </div>
            <div class="resume-item">
                <div class="resume-value">{{ $resumePeriode->total_mortalite }}</div>
                <div class="resume-label">Mortalité Totale</div>
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>Rapport généré automatiquement par le système de gestion d'élevage</p>
        <p>© {{ date('Y') }} - Élevage Poules Pondeuses</p>
    </div>
</body>
</html>
