@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: sans-serif; margin: 20px; background: #f5f5f5; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
        h2 { margin-top: 0; font-size: 16px; color: #333; }
        .kpi { display: flex; gap: 20px; margin-bottom: 20px; }
        .kpi-box { flex: 1; background: white; padding: 20px; border-radius: 8px; text-align: center; }
        .kpi-box .valeur { font-size: 28px; font-weight: bold; }
        .kpi-box .label { font-size: 13px; color: #666; }
    </style>
</head>
    <h1>Tableau de bord — Inondations & Permis</h1>

    <div class="kpi" id="kpi-container"></div>

    <div class="grid">
        <x-card title="Inondations déclarées par quartier">
            <canvas id="chartQuartiers"></canvas>
        </x-card>
        <x-card title="Évolution mensuelle des déclarations">
            <canvas id="chartMois"></canvas>
        </x-card>
        <x-card title="Permis par statut">
            <canvas id="chartStatut"></canvas>
        </x-card>
        <x-card title="Taux de refus : zone inondable vs hors zone">
            <canvas id="chartRisque"></canvas>
        </x-card>
    </div>

    <script>
        fetch('/api/statistiques', {
                headers: {
                    'Authorization': `Bearer ${window.apiToken}`,
                },
            })
            .then(r => r.json())
            .then(data => {
                // KPI en haut
                const kpiContainer = document.getElementById('kpi-container');
                const totalInondations = data.inondations_par_quartier.reduce((s, i) => s + i.total, 0);
                const totalPermis = data.permis_par_statut.reduce((s, p) => s + p.total, 0);
                kpiContainer.innerHTML = `
                    <div class="kpi-box"><div class="valeur">${totalInondations}</div><div class="label">Inondations déclarées</div></div>
                    <div class="kpi-box"><div class="valeur">${totalPermis}</div><div class="label">Demandes de permis</div></div>
                    <div class="kpi-box"><div class="valeur">${data.permis_en_zone_inondable.refuses}</div><div class="label">Refusés en zone à risque</div></div>
                `;

                // Graphique 1 : inondations par quartier
                new Chart(document.getElementById('chartQuartiers'), {
                    type: 'bar',
                    data: {
                        labels: data.inondations_par_quartier.map(i => i.quartier),
                        datasets: [{ label: 'Déclarations', data: data.inondations_par_quartier.map(i => i.total), backgroundColor: '#3388ff' }]
                    }
                });

                // Graphique 2 : évolution mensuelle
                new Chart(document.getElementById('chartMois'), {
                    type: 'line',
                    data: {
                        labels: data.inondations_par_mois.map(i => i.mois),
                        datasets: [{ label: 'Déclarations', data: data.inondations_par_mois.map(i => i.total), borderColor: '#d73027', fill: false }]
                    }
                });

                // Graphique 3 : permis par statut
                new Chart(document.getElementById('chartStatut'), {
                    type: 'doughnut',
                    data: {
                        labels: data.permis_par_statut.map(p => p.statut),
                        datasets: [{ data: data.permis_par_statut.map(p => p.total), backgroundColor: ['#fee08b', '#1a9850', '#d73027'] }]
                    }
                });

                // Graphique 4 : refus zone vs hors zone
                new Chart(document.getElementById('chartRisque'), {
                    type: 'bar',
                    data: {
                        labels: ['En zone inondable', 'Hors zone inondable'],
                        datasets: [
                            { label: 'Acceptés', data: [data.permis_en_zone_inondable.acceptes, data.permis_hors_zone_inondable.acceptes], backgroundColor: '#1a9850' },
                            { label: 'Refusés', data: [data.permis_en_zone_inondable.refuses, data.permis_hors_zone_inondable.refuses], backgroundColor: '#d73027' }
                        ]
                    },
                    options: { scales: { x: { stacked: true }, y: { stacked: true } } }
                });
            });
    </script>
</div>
@endsection