@extends('layouts.app')

@section('title', 'Demandes de permis')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-10">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#333]">Demandes de permis</h1>
            <p class="text-sm text-[#666]">Demandes de permis de construire en attente d'instruction.</p>
        </div>
        @if (auth()->user()->role === 'administrateur')
            <a href="{{ route('permis.create', ['saisie' => 'admin']) }}"
               class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
                + Nouvelle demande
            </a>
        @endif
    </div>
    @if (session('status'))
        <p class="mb-4 rounded-lg bg-[#e8f8e8] p-3 text-sm text-[#157a3f]">{{ session('status') }}</p>
    @endif

    @forelse ($demandes as $demande)
        @php
            $dateDemande = $demande->date_demande ?? $demande->created_at;
            $joursAttente = max(0, (int) $dateDemande->copy()->startOfDay()->diffInDays(now()->startOfDay(), false));
            $urgent = $joursAttente >= config('triage.demande_urgent_after_days');
            $bordure = match (true) {
                $demande->niveau_risque_detecte === 'élevé' => 'border-[#d73027] bg-[#fff5f5]',
                $urgent => 'border-[#d73027] bg-[#fff5f5]',
                $demande->en_zone_inondable => 'border-[#fc8d59] bg-[#fff8e8]',
                default => 'border-[#3388ff] bg-[#e8f4ff]',
            };
        @endphp
        <div class="mb-3 flex items-center justify-between rounded-lg border-l-4 p-4 {{ $bordure }}">
            <div>
                <p class="font-semibold text-[#333]">
                    Demande n° {{ $demande->id }}
                    @if ($urgent)
                        <span class="ml-2 rounded-full bg-[#d73027] px-2 py-0.5 text-xs font-semibold text-white">Urgent</span>
                    @endif
                </p>
                <p class="text-sm text-[#666]">{{ $demande->type_construction }}</p>
                <p class="text-xs text-[#888]">
                    En attente depuis {{ $joursAttente }} {{ $joursAttente > 1 ? 'jours' : 'jour' }}
                    @if ($demande->en_zone_inondable)
                        · <span class="font-semibold text-[#d73027]">zone inondable ({{ $demande->niveau_risque_detecte ?? 'niveau à vérifier' }})</span>
                    @endif
                </p>
                <p class="mt-1 text-xs font-medium {{ $demande->dossierComplet() ? 'text-[#157a3f]' : 'text-[#b45309]' }}">
                    {{ $demande->dossierComplet() ? 'Dossier complet' : count($demande->piecesManquantes()) . ' pièce(s) manquante(s)' }}
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('details.permis', $demande) }}"
                   class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
                    Instruire
                </a>
                @if (auth()->user()->role === 'administrateur')
                    <a href="{{ route('admin.demandes.edit', $demande) }}" class="rounded-lg border border-[#3388ff] px-3 py-2 text-sm text-[#3388ff]">
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('admin.demandes.destroy', $demande) }}"
                          onsubmit="return confirm('Supprimer cette demande ? Elle sera retirée des listes.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-[#d73027] px-3 py-2 text-sm text-[#d73027]">
                            Supprimer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <p class="text-sm text-[#666]">Aucune demande en attente.</p>
    @endforelse
</div>
@endsection
