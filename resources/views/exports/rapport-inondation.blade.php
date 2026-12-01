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
        .statut { font-weight: bold; }
        .pied { margin-top: 30px; font-size: 10px; color: #888; }
    </style>
</head>
<body>
    @php
        $coordonnees = $inondation->geom
            ? [$inondation->geom->latitude, $inondation->geom->longitude]
            : null;
    @endphp
    <h1>Rapport de déclaration d'inondation n° {{ $inondation->id }}</h1>
    <p>Édité le {{ now()->format('d/m/Y H:i') }}</p>

    <h2>Déclaration</h2>
    <table>
        <tr><td class="label">Statut</td><td class="statut">{{ $inondation->statut }}</td></tr>
        <tr><td class="label">Date</td><td>{{ $inondation->date_declaration?->format('d/m/Y H:i') ?? 'Non renseignée' }}</td></tr>
        <tr><td class="label">Canal</td><td>{{ str_replace('_', ' ', $inondation->canal ?? 'en_ligne') }}</td></tr>
        <tr><td class="label">Quartier</td><td>{{ $inondation->quartier?->nom ?? 'Non détecté' }}</td></tr>
        <tr>
            <td class="label">Coordonnées</td>
            <td>{{ $coordonnees ? number_format($coordonnees[0], 6) . ', ' . number_format($coordonnees[1], 6) : 'Non renseignées' }}</td>
        </tr>
        <tr><td class="label">Type</td><td>{{ $inondation->type_label }}</td></tr>
        <tr><td class="label">Description</td><td>{{ $inondation->description ?: 'Aucune' }}</td></tr>
    </table>

    @if ($complet)
        <h2>Déclarant</h2>
        <table>
            <tr><td class="label">Nom</td><td>{{ $inondation->nom_declarant ?? $inondation->user?->name ?? '—' }}</td></tr>
            <tr><td class="label">Prénom</td><td>{{ $inondation->prenom_declarant ?? '—' }}</td></tr>
            <tr><td class="label">Téléphone</td><td>{{ $inondation->telephone_declarant ?? '—' }}</td></tr>
            <tr><td class="label">Email du compte</td><td>{{ $inondation->user?->email ?? '—' }}</td></tr>
        </table>
    @endif

    @if ($inondation->statut === 'rejetée' && $inondation->motif_rejet)
        <h2>Motif du rejet</h2>
        <p>{{ $inondation->motif_rejet }}</p>
    @endif

    @if ($inondation->photo_path && file_exists(storage_path('app/public/' . $inondation->photo_path)))
        <h2>Photo</h2>
        <img src="{{ storage_path('app/public/' . $inondation->photo_path) }}" style="max-width: 420px;">
    @endif

    <p class="pied">Plateforme de gestion des inondations et des permis de construire, commune de Keur Massar.</p>
</body>
</html>
