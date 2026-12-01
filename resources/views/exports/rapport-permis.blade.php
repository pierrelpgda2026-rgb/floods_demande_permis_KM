<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; color: #1e5aa8; margin-bottom: 4px; }
        h2 { font-size: 14px; margin-top: 18px; border-bottom: 1px solid #ddd; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        td { padding: 5px 4px; border-bottom: 1px solid #eee; vertical-align: top; }
        td.label { width: 35%; color: #888; }
        .pied { margin-top: 30px; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    <h1>Demande de permis de construire n° {{ $demande->id }}</h1>
    <p>Édité le {{ now()->format('d/m/Y H:i') }}</p>

    <h2>Projet</h2>
    <table>
        <tr><td class="label">Statut</td><td>{{ $demande->statut }}</td></tr>
        <tr><td class="label">Date de la demande</td><td>{{ $demande->date_demande?->format('d/m/Y H:i') ?? 'Non renseignée' }}</td></tr>
        <tr><td class="label">Type de construction</td><td>{{ $demande->type_construction ?? 'Non renseigné' }}</td></tr>
        <tr><td class="label">Description</td><td>{{ $demande->description_projet ?: 'Aucune' }}</td></tr>
        <tr><td class="label">Titre foncier définitif</td><td>{{ $demande->titre_foncier_definitif ? 'Oui' : 'Non' }}</td></tr>
    </table>

    <h2>Parcelle et risque</h2>
    <table>
        <tr><td class="label">Référence cadastrale</td><td>{{ $demande->parcelle?->reference_cadastrale ?? 'Non renseignée' }}</td></tr>
        <tr><td class="label">Quartier</td><td>{{ $demande->parcelle?->quartier?->nom ?? 'Non détecté' }}</td></tr>
        <tr><td class="label">Zone inondable</td><td>{{ $demande->en_zone_inondable ? 'Oui' : 'Non' }}</td></tr>
        <tr><td class="label">Niveau de risque détecté</td><td>{{ $demande->niveau_risque_detecte ?? '—' }}</td></tr>
    </table>

    <h2>Demandeur et instruction</h2>
    <table>
        <tr><td class="label">Demandeur</td><td>{{ $demande->demandeur?->name ?? '—' }}</td></tr>
        <tr><td class="label">Agent instructeur</td><td>{{ $demande->agentInstructeur?->name ?? 'Non assigné' }}</td></tr>
        <tr><td class="label">Date de décision</td><td>{{ $demande->date_decision?->format('d/m/Y H:i') ?? 'Pas encore décidée' }}</td></tr>
        <tr><td class="label">Motif de la décision</td><td>{{ $demande->motif_decision ?? '—' }}</td></tr>
    </table>

    <p class="pied">Plateforme de gestion des inondations et des permis de construire, commune de Keur Massar.</p>
</body>
</html>
