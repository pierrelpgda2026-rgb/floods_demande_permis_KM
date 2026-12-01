@extends('layouts.app')

@section('title', 'Déclaration n° ' . $declaration->id)

@php
    $statuts = [
        'en_attente' => ['Non vérifiée', 'bg-[#fff8e8] text-[#b45309]'],
        'vérifiée' => ['Vérifiée', 'bg-[#e8f8e8] text-[#157a3f]'],
        'rejetée' => ['Rejetée', 'bg-[#ffe8e8] text-[#b8220a]'],
    ];
    [$libelleStatut, $classeStatut] = $statuts[$declaration->statut] ?? [$declaration->statut, 'bg-[#f5f5f5] text-[#333]'];
    $type = $declaration->type_label;
    $coords = $declaration->geom
        ? [$declaration->geom->latitude, $declaration->geom->longitude]
        : null;
@endphp

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10">
    <a href="{{ url()->previous() }}" class="text-sm text-[#3388ff] hover:underline">← Retour</a>

    @if (session('status'))
        <p class="mt-4 rounded-lg bg-[#e8f8e8] p-3 text-sm text-[#157a3f]">{{ session('status') }}</p>
    @endif
    @if ($declaration->trashed())
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-[#fff8e8] p-3 text-sm text-[#b45309]">
            <span>Cette déclaration a été supprimée le {{ $declaration->deleted_at->format('d/m/Y H:i') }}. Elle est conservée dans l'historique.</span>
            @if (auth()->user()->role === 'administrateur')
                <form method="POST" action="{{ route('admin.declarations.restore', $declaration->id) }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-[#157a3f] px-3 py-1.5 text-[#157a3f] hover:bg-[#e8f8e8]">Restaurer</button>
                </form>
            @endif
        </div>
    @endif

    <div class="mt-4 mb-6 flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-2xl font-bold text-[#333]">Déclaration n° {{ $declaration->id }}</h1>
        <span class="rounded-full px-3 py-1 text-sm font-semibold {{ $classeStatut }}">{{ $libelleStatut }}</span>
    </div>

    <div class="rounded-lg border border-[#e8e8e8] bg-white p-6">
        <a href="{{ route('exports.inondation.pdf', $declaration) }}"
           class="mb-6 inline-block rounded-lg border border-[#3388ff] px-4 py-2 text-sm text-[#3388ff] hover:bg-[#e8f4ff]">
            Télécharger le rapport (PDF)
        </a>
        @if (auth()->user()->role === 'administrateur' && ! $declaration->trashed())
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="{{ route('admin.declarations.edit', $declaration) }}" class="rounded-lg border border-[#3388ff] px-3 py-1.5 text-sm text-[#3388ff] hover:bg-[#e8f4ff]">
                    Modifier
                </a>
                <form method="POST" action="{{ route('admin.declarations.destroy', $declaration) }}"
                      onsubmit="return confirm('Supprimer cette déclaration ? Elle sera retirée des listes.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-[#d73027] px-3 py-1.5 text-sm text-[#d73027] hover:bg-[#ffe8e8]">
                        Supprimer
                    </button>
                </form>
            </div>
        @endif

        <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[#888]">Type</dt>
                <dd class="font-medium text-[#333]">{{ $type }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Date de déclaration</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->date_declaration?->format('d/m/Y H:i') ?? $declaration->created_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Quartier</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->quartier?->nom ?? 'Non détecté' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Coordonnées</dt>
                <dd class="font-medium text-[#333]">
                    {{ $coords ? number_format($coords[0], 6) . ', ' . number_format($coords[1], 6) : 'Non renseignées' }}
                </dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-[#888]">Description</dt>
                <dd class="whitespace-pre-line text-[#333]">{{ $declaration->description ?: 'Aucune description' }}</dd>
            </div>
        </dl>

        @if ($declaration->statut === 'rejetée' && $declaration->motif_rejet)
            <div class="mt-6 rounded-lg bg-[#ffe8e8] p-3 text-sm text-[#b8220a]">
                <strong>Motif du rejet :</strong> {{ $declaration->motif_rejet }}
            </div>
        @endif

        <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Déclarant</h2>
        <dl class="grid grid-cols-1 gap-x-6 gap-y-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[#888]">Nom</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->nom_declarant ?? $declaration->user?->name ?? 'Non renseigné' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Prénom</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->prenom_declarant ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Téléphone</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->telephone_declarant ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Compte associé</dt>
                <dd class="font-medium text-[#333]">{{ $declaration->user ? 'Oui' : 'Non (déclaration anonyme)' }}</dd>
            </div>
            <div>
                <dt class="text-[#888]">Canal de réception</dt>
                <dd class="font-medium text-[#333]">{{ str_replace('_', ' ', $declaration->canal) }}</dd>
            </div>
            @if ($declaration->enregistre_par_id)
                <div>
                    <dt class="text-[#888]">Saisie par</dt>
                    <dd class="font-medium text-[#333]">{{ $declaration->enregistrePar?->name ?? 'Compte supprimé' }}</dd>
                </div>
            @endif
        </dl>

        @if (! $declaration->trashed()
            && (auth()->user()->role === 'administrateur'
                || (auth()->user()->role === 'agent_instructeur' && $declaration->statut === 'en_attente')))
            <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Décision</h2>
            <form method="POST" action="{{ route('decisions.declaration', $declaration) }}" class="space-y-3">
                @csrf
                <div>
                    <label for="statut-decision" class="mb-1 block text-sm font-medium">Décision</label>
                    <select id="statut-decision" name="statut" required class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">
                        <option value="vérifiée" @selected(old('statut', $declaration->statut) === 'vérifiée')>Valider</option>
                        <option value="rejetée" @selected(old('statut', $declaration->statut) === 'rejetée')>Rejeter</option>
                    </select>
                </div>
                <div>
                    <label for="motif_rejet" class="mb-1 block text-sm font-medium">Motif (obligatoire pour un rejet)</label>
                    <textarea id="motif_rejet" name="motif_rejet" rows="3" maxlength="1000"
                              class="w-full rounded border border-[#ddd] px-3 py-2 text-sm">{{ old('motif_rejet', $declaration->motif_rejet) }}</textarea>
                    @error('motif_rejet')
                        <p class="mt-1 text-xs text-[#d73027]">{{ $message }}</p>
                    @enderror
                    @error('statut')
                        <p class="mt-1 text-xs text-[#d73027]">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-[#888]">N’indiquez pas de nom ni de numéro de téléphone dans ce motif.</p>
                </div>
                <button type="submit" class="rounded-lg bg-[#3388ff] px-4 py-2 text-sm text-white hover:bg-[#1e5aa8]">
                    Enregistrer la décision
                </button>
            </form>
        @endif

        @if ($declaration->photo_path)
            <h2 class="mt-8 mb-3 text-base font-semibold text-[#333]">Photo</h2>
            <img src="{{ asset('storage/' . $declaration->photo_path) }}" alt="Photo de la déclaration"
                 class="max-h-96 rounded-lg border border-[#e8e8e8]">
        @endif
    </div>
</div>
@endsection