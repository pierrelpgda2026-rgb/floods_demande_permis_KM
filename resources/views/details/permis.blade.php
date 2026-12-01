@extends('layouts.app')

@section('title', 'Demande n° ' . $demande->id)

@php
    $statuts = [
        'en_attente' => ['En attente', 'bg-[#fff8e8] text-[#b45309]'],
        'accepté' => ['Accepté', 'bg-[#e8f8e8] text-[#157a3f]'],
        'refusé' => ['Refusé', 'bg-[#ffe8e8] text-[#b8220a]'],
    ];
    [$libelleStatut, $classeStatut] = $statuts[$demande->statut] ?? [$demande->statut, 'bg-[#f5f5f5] text-[#333]'];
@endphp

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <a href="{{ url()->previous() }}" class="text-sm text-[#3388ff] hover:underline">← Retour</a>

    @if (session('status'))
        <p class="mt-4 rounded-lg bg-[#e8f8e8] p-3 text-sm text-[#157a3f]">{{ session('status') }}</p>
    @endif
    @if ($demande->trashed())
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-[#fff8e8] p-3 text-sm text-[#b45309]">
            <span>Cette demande a été supprimée le {{ $demande->deleted_at->format('d/m/Y H:i') }}. Elle est conservée dans l'historique.</span>
            @if (auth()->user()->role === 'administrateur')
                <form method="POST" action="{{ route('admin.demandes.restore', $demande->id) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-[#157a3f] px-3 py-1.5 text-[#157a3f] hover:bg-[#e8f8e8]">Restaurer</button>
                </form>
            @endif
        </div>
    @endif

    <div class="mt-4 mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-[#333]">Demande de permis n° {{ $demande->id }}</h1>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $classeStatut }}">{{ $libelleStatut }}</span>
    </div>

    <div class="rounded-lg border border-[#e8e8e8] bg-white p-6">
        <a href="{{ route('exports.permis.pdf', $demande) }}"
           class="mb-6 inline-block rounded-lg border border-[#3388ff] px-4 py-2 text-sm text-[#3388ff] hover:bg-[#e8f4ff]">
            Télécharger le rapport (PDF)
        </a>
        @if (auth()->user()->role === 'administrateur' && ! $demande->trashed())
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="{{ route('admin.demandes.edit', $demande) }}" class="rounded-lg border border-[#3388ff] px-3 py-1.5 text-sm text-[#3388ff] hover:bg-[#e8f4ff]">
                    Modifier
                </a>
                <form method="POST" action="{{ route('admin.demandes.destroy', $demande) }}"
                      onsubmit="return confirm('Supprimer cette demande ? Elle sera retirée des listes.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-[#d73027] px-3 py-1.5 text-sm text-[#d73027] hover:bg-[#ffe8e8]">
                        Supprimer
                    </button>
                </form>
            </div>
        @endif

        <h2 class="mb-3 text-base font-semibold text-[#333]">Projet</h2>
        <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[#888]">Type de construction</dt>
                <dd class="font-medium text-[#333]">{{ $demande->type_construction ?? 'Non renseigné' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Date de la demande</dt>
                <dd class="font-medium text-[#333]">{{ $demande->date_demande?->format('d/m/Y H:i') ?? $demande->created_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-[#888]">Description</dt>
                <dd class="whitespace-pre-line text-[#333]">{{ $demande->description_projet ?: 'Aucune description' }}</dd>
            </div>
        </dl>

        <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Parcelle et risque</h2>
        <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[#888]">Référence cadastrale</dt>
                <dd class="font-medium text-[#333]">{{ $demande->parcelle?->reference_cadastrale ?? 'Non renseignée' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Quartier</dt>
                <dd class="font-medium text-[#333]">{{ $demande->parcelle?->quartier?->nom ?? 'Non détecté' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Zone inondable</dt>
                <dd class="font-medium text-[#333]">{{ $demande->en_zone_inondable ? 'Oui' : 'Non' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Niveau de risque détecté</dt>
                <dd class="font-medium text-[#333]">{{ $demande->niveau_risque_detecte ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Titre foncier définitif</dt>
                <dd class="font-medium text-[#333]">{{ $demande->titre_foncier_definitif ? 'Oui' : 'Non' }}</dd>
            </div>
        </dl>

        <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Parcelle sur la carte</h2>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <div id="carte-parcelle" class="h-72 rounded-lg border border-[#e8e8e8]" aria-label="Carte de la parcelle"></div>
        <p class="mt-2 text-xs text-[#666]">Coordonnées du centre : {{ $centre ?? '—' }}</p>

        <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Demandeur et instruction</h2>
        <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[#888]">Demandeur</dt>
                <dd class="font-medium text-[#333]">{{ $demande->demandeur?->name ?? 'Non renseigné' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Agent instructeur</dt>
                <dd class="font-medium text-[#333]">{{ $demande->agentInstructeur?->name ?? 'Non assigné' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Date de décision</dt>
                <dd class="font-medium text-[#333]">{{ $demande->date_decision?->format('d/m/Y H:i') ?? 'Pas encore décidée' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Motif de la décision</dt>
                <dd class="font-medium text-[#333]">{{ $demande->motif_decision ?? '—' }}</dd>
            </div>
        </dl>

        @if (! $demande->trashed()
            && (auth()->user()->role === 'administrateur'
                || (auth()->user()->role === 'agent_instructeur' && $demande->statut === 'en_attente')))
            <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Décision</h2>
            <form method="POST" action="{{ route('decisions.permis', $demande) }}" class="space-y-3">
                @csrf
                <div>
                    <label for="statut-decision" class="mb-1 block text-sm font-medium">Décision</label>
                    <select id="statut-decision" name="statut" required class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">
                        <option value="accepté" @selected(old('statut', $demande->statut) === 'accepté')>Accepter</option>
                        <option value="refusé" @selected(old('statut', $demande->statut) === 'refusé')>Refuser</option>
                    </select>
                    @error('statut')
                        <p class="mt-1 text-xs text-[#d73027]">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="motif_decision" class="mb-1 block text-sm font-medium">Motif (obligatoire pour un refus)</label>
                    <textarea id="motif_decision" name="motif_decision" rows="3" maxlength="1000"
                              class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">{{ old('motif_decision', $demande->motif_decision) }}</textarea>
                    @error('motif_decision')
                        <p class="mt-1 text-xs text-[#d73027]">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
                    Enregistrer la décision
                </button>
            </form>
        @endif

        <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Pièces du dossier</h2>
        @if ($demande->piecesManquantes())
            <p class="mb-2 text-sm text-[#b45309]">{{ count($demande->piecesManquantes()) }} pièce(s) obligatoire(s) manquante(s).</p>
            <ul class="mb-4 list-disc space-y-1 pl-5 text-sm text-[#666]">
                @foreach ($demande->piecesManquantes() as $pieceManquante)
                    <li>{{ $pieceManquante }}</li>
                @endforeach
            </ul>
        @else
            <p class="mb-2 text-sm text-[#157a3f]">Dossier complet.</p>
        @endif
        @foreach ($demande->pieces as $piece)
            <p class="mb-1 text-sm text-[#333]">
                {{ \App\Enums\PieceDossier::tryFrom($piece->type_piece)?->libelle() ?? $piece->type_piece }}
                @unless ($demande->trashed())
                    <a href="{{ route('permis.piece.download', [$demande, $piece]) }}" class="text-[#3388ff] underline">Télécharger</a>
                @endunless
            </p>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const parcelle = @json($geojson);
    const carteParcelle = L.map('carte-parcelle');

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(carteParcelle);

    if (parcelle) {
        const coucheParcelle = L.geoJSON(parcelle, {
            style: { color: '#3388ff', weight: 2, fillOpacity: 0.3 },
        }).addTo(carteParcelle);
        carteParcelle.fitBounds(coucheParcelle.getBounds(), { padding: [20, 20] });
    } else {
        carteParcelle.setView([14.79, -17.32], 13);
    }
</script>
@endpush