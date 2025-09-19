<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport {{ $nomMois }} {{ $annee }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .stats { display: flex; justify-content: space-around; margin: 20px 0; }
        .stat-card { text-align: center; padding: 15px; border: 1px solid #ddd; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="header">
        <h1>Rapport Mensuel - {{ $nomMois }} {{ $annee }}</h1>
        <p>Élevage de Poules Pondeuses</p>
    </div>

    <div class="stats">
        <div class="stat-card">
            <h3>{{ $rapportMois->total_oeufs }}</h3>
            <p>Œufs Collectés</p>
        </div>
        <div class="stat-card">
            <h3>{{ $rapportMois->taux_ponte_moyen }}%</h3>
            <p>Taux de Ponte</p>
        </div>
        <div class="stat-card">
            <h3>{{ $rapportMois->consommation_totale }} kg</h3>
            <p>Consommation</p>
        </div>
    </div>

    <h2>Données Quotidiennes</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Œufs Collectés</th>
                <th>Consommation (kg)</th>
                <th>Mortalité</th>
                <th>Observations</th>
            </tr>
        </thead>
        <tbody>
            @foreach($donneesQuotidiennes as $donnee)
            <tr>
                <td>{{ $donnee->date }}</td>
                <td>{{ $donnee->oeufs_collectes }}</td>
                <td>{{ $donnee->consommation }}</td>
                <td>{{ $donnee->mortalite }}</td>
                <td>{{ $donnee->observations }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Rapport généré le {{ $dateGeneration }}</p>
    </div>
</body>
</html>
