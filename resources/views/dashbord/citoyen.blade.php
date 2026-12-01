@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1>Mon tableau de bord</h1>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: #e8f4f8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['total_demandes'] }}</div>
            <div style="font-size: 13px; color: #666;">Demandes de permis</div>
        </div>
        <div style="background: #e8f8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_acceptes'] }}</div>
            <div style="font-size: 13px; color: #666;">Acceptés</div>
        </div>
        <div style="background: #f8e8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_refuses'] }}</div>
            <div style="font-size: 13px; color: #666;">Refusés</div>
        </div>
        <div style="background: #fff8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['permis_en_attente'] }}</div>
            <div style="font-size: 13px; color: #666;">En attente</div>
        </div>
    </div>

    <h2>Mes demandes de permis</h2>
    @if ($demandes->isEmpty())
        <p>Aucune demande.</p>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f5f5f5;">
                    <th style="padding: 10px; text-align: left;">ID</th>
                    <th style="padding: 10px; text-align: left;">Quartier</th>
                    <th style="padding: 10px; text-align: left;">Type</th>
                    <th style="padding: 10px; text-align: left;">Statut</th>
                    <th style="padding: 10px; text-align: left;">Date</th>
                    <th style="padding: 10px; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($demandes as $demande)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;">#{{ $demande->id }}</td>
                        <td style="padding: 10px;">{{ $demande->parcelle->quartier?->nom ?? 'N/A' }}</td>
                        <td style="padding: 10px;">{{ $demande->type_construction }}</td>
                        <td style="padding: 10px;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: {{ $demande->statut === 'en_attente' ? '#fee08b' : ($demande->statut === 'accepté' ? '#1a9850; color: white;' : '#d73027; color: white;') }}">
                                {{ ucfirst($demande->statut) }}
                            </span>
                        </td>
                        <td style="padding: 10px;">{{ $demande->date_demande->format('d/m/Y') }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('exports.permis.pdf', $demande) }}" style="color: #3388ff; text-decoration: none;">Télécharger le rapport (PDF)</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2 style="margin-top: 30px;">Mes déclarations d'inondation</h2>
    @if ($declarations->isEmpty())
        <p>Aucune déclaration.</p>
    @else
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f5f5f5;">
                    <th style="padding: 10px; text-align: left;">ID</th>
                    <th style="padding: 10px; text-align: left;">Quartier</th>
                    <th style="padding: 10px; text-align: left;">Statut</th>
                    <th style="padding: 10px; text-align: left;">Date</th>
                    <th style="padding: 10px; text-align: left;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($declarations as $decl)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px;">#{{ $decl->id }}</td>
                        <td style="padding: 10px;">{{ $decl->quartier?->nom ?? 'N/A' }}</td>
                        <td style="padding: 10px;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: bold; background: {{ $decl->statut === 'en_attente' ? '#fee08b' : ($decl->statut === 'vérifiée' ? '#1a9850; color: white;' : '#d73027; color: white;') }}">
                                {{ ucfirst($decl->statut) }}
                            </span>
                        </td>
                        <td style="padding: 10px;">{{ $decl->date_declaration->format('d/m/Y H:i') }}</td>
                        <td style="padding: 10px;">
                            <a href="{{ route('exports.inondation.pdf', $decl) }}" style="color: #3388ff; text-decoration: none;">Télécharger le rapport (PDF)</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection