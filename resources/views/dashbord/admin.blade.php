@extends('layouts.app')

@section('content')
<div style="max-width: 1200px; margin: 0 auto; padding: 20px;">
    <h1>Tableau de bord — Administration</h1>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: #e8f4f8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['total_utilisateurs'] }}</div>
            <div style="font-size: 13px; color: #666;">Utilisateurs</div>
            <div style="font-size: 12px; color: #999; margin-top: 8px;">
                Citoyens: {{ $stats['citoyens'] }}, Agents: {{ $stats['agents'] }}, Administrateurs: {{ $stats['administrateurs'] }}
            </div>
        </div>
        <div style="background: #e8f8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['total_demandes'] }}</div>
            <div style="font-size: 13px; color: #666;">Demandes de permis</div>
            <div style="font-size: 12px; color: #999; margin-top: 8px;">
                En attente: {{ $stats['demandes_en_attente'] }}
            </div>
        </div>
        <div style="background: #f8e8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['total_declarations'] }}</div>
            <div style="font-size: 13px; color: #666;">Déclarations d'inondation</div>
            <div style="font-size: 12px; color: #999; margin-top: 8px;">
                Non vérifiées: {{ $stats['declarations_non_verifiees'] }}
            </div>
        </div>
        <div style="background: #f8f8e8; padding: 20px; border-radius: 8px;">
            <div style="font-size: 28px; font-weight: bold;">{{ $stats['actions_tracees'] }}</div>
            <div style="font-size: 13px; color: #666;">Actions tracées</div>
        </div>
    </div>

    <section class="mb-8">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-xl font-semibold text-[#333]">Historique des 20 dernières actions</h2>
            <a href="{{ route('historique.index') }}" class="text-sm text-[#3388ff] hover:underline">
                Voir tout l'historique →
            </a>
        </div>

        @forelse ($historique as $action)
            @php
                $urlDetail = match ($action->entite_type) {
                    'inondation_declaree' => route('details.declaration', $action->entite_id),
                    'permis', 'demande_permis' => route('details.permis', $action->entite_id),
                    default => null,
                };
            @endphp

            <div class="mb-2 rounded-lg border border-[#e8e8e8] bg-white p-3 text-sm">
                <div class="flex flex-wrap justify-between gap-x-4 gap-y-1">
                    <span>
                        <span class="font-semibold text-[#333]">{{ $action->user?->name ?? 'Visiteur' }}</span>
                        — {{ $action->action }}
                        <span class="text-[#888]">({{ $action->entite_type }} #{{ $action->entite_id }})</span>
                    </span>
                    <span class="flex items-center gap-3 text-xs text-[#888]">
                        {{ $action->created_at->format('d/m/Y H:i') }}
                        @if ($urlDetail)
                            <a href="{{ $urlDetail }}" class="rounded-lg border border-[#3388ff] px-3 py-1 text-xs text-[#3388ff] hover:bg-[#e8f4ff]">
                                Détails
                            </a>
                        @endif
                    </span>
                </div>

                @if (!empty($action->details))
                    <dl class="mt-2 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-xs text-[#666]">
                        @foreach ($action->details as $cle => $valeur)
                            <dt class="font-medium capitalize">{{ str_replace('_', ' ', $cle) }}</dt>
                            <dd>
                                @if (is_array($valeur))
                                    {{ json_encode($valeur, JSON_UNESCAPED_UNICODE) }}
                                @elseif (is_bool($valeur))
                                    {{ $valeur ? 'Oui' : 'Non' }}
                                @else
                                    {{ $valeur ?? '—' }}
                                @endif
                            </dd>
                        @endforeach
                    </dl>
                @endif
            </div>
        @empty
            <p class="text-sm text-[#666]">Aucune action enregistrée.</p>
        @endforelse
    </section>
</div>
@endsection